<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SyncDomainEnumsCommand extends Command
{
    protected $signature = 'enums:sync {--only=* : Enum names to sync}';

    protected $description = 'Sync domain enums, model casts, and front-end option exports';

    public function handle(): int
    {
        $definitions = config('domain-enums.enums', []);

        if (!is_array($definitions) || $definitions === []) {
            $this->warn('No enum definitions found in config/domain-enums.php.');
            return self::SUCCESS;
        }

        $only = collect((array) $this->option('only'))
            ->map(static fn ($value) => strtolower(trim((string) $value)))
            ->filter()
            ->values()
            ->all();

        $frontendExports = [];
        $processed = 0;

        foreach ($definitions as $definition) {
            if (!is_array($definition)) {
                continue;
            }

            $enumName = (string) ($definition['enum'] ?? '');
            if ($enumName === '') {
                $this->warn('Skipping enum definition without "enum" key.');
                continue;
            }

            if ($only !== [] && !in_array(strtolower($enumName), $only, true)) {
                continue;
            }

            $backingType = (string) ($definition['backing_type'] ?? 'string');
            if (!in_array($backingType, ['string', 'int'], true)) {
                $this->warn("Skipping {$enumName}: unsupported backing type {$backingType}.");
                continue;
            }

            $items = $this->normalizeItems((array) ($definition['items'] ?? []), $enumName);
            if ($items === []) {
                $this->warn("Skipping {$enumName}: no valid items found.");
                continue;
            }

            $this->writeEnumFile($enumName, $backingType, $items);
            $this->info("Synced enum: {$enumName}");

            $model = $definition['model'] ?? null;
            $field = $definition['field'] ?? null;
            if (is_string($model) && is_string($field) && $field !== '') {
                $result = $this->syncModelCast($model, $field, $enumName);
                if ($result !== null) {
                    $this->line($result);
                }
            }

            $frontendExports[] = [
                'enum' => $enumName,
                'export' => (string) ($definition['frontend_export'] ?? Str::camel($enumName) . 'Options'),
                'items' => $items,
            ];

            $processed++;
        }

        if ($processed === 0) {
            $this->warn('No enums were processed.');
            return self::SUCCESS;
        }

        $targetFile = (string) config('domain-enums.frontend.target_file', '');
        if ($targetFile !== '' && $frontendExports !== []) {
            $resolvedTargetFile = $this->resolvePath($targetFile);
            $this->writeFrontendExports($resolvedTargetFile, $frontendExports);
            $this->info("Synced front-end options: {$resolvedTargetFile}");
        }

        return self::SUCCESS;
    }

    private function normalizeItems(array $items, string $enumName): array
    {
        $normalized = [];
        $caseNames = [];
        $values = [];

        foreach ($items as $item) {
            $value = null;
            $label = null;
            $case = null;

            if (is_scalar($item)) {
                $value = $item;
                $label = (string) $item;
            }

            if (is_array($item)) {
                $value = $item['value'] ?? null;
                $label = $item['label'] ?? $value;
                $case = $item['case'] ?? null;
            }

            if (!is_scalar($value)) {
                $this->warn("Skipping invalid item in {$enumName}: missing scalar value.");
                continue;
            }

            if (!is_scalar($label)) {
                $label = $value;
            }

            if (!is_string($case) || $case === '') {
                $case = $this->makeCaseName((string) $value);
            }

            if (in_array($case, $caseNames, true)) {
                $this->warn("Skipping duplicated case {$case} in {$enumName}.");
                continue;
            }

            $valueKey = is_string($value) ? $value : (string) $value;
            if (in_array($valueKey, $values, true)) {
                $this->warn("Skipping duplicated value {$valueKey} in {$enumName}.");
                continue;
            }

            $caseNames[] = $case;
            $values[] = $valueKey;

            $normalized[] = [
                'case' => $case,
                'value' => $value,
                'label' => (string) $label,
            ];
        }

        return $normalized;
    }

    private function makeCaseName(string $value): string
    {
        $name = Str::upper($value);
        $name = str_replace(['+', '-'], ['_POSITIVE', '_NEGATIVE'], $name);
        $name = preg_replace('/[^A-Z0-9_]+/', '_', $name) ?? '';
        $name = preg_replace('/_{2,}/', '_', $name) ?? '';
        $name = trim($name, '_');

        if ($name === '' || is_numeric($name[0])) {
            $name = 'VALUE_' . $name;
        }

        return $name;
    }

    private function writeEnumFile(string $enumName, string $backingType, array $items): void
    {
        $enumDir = app_path('Enums');
        if (!is_dir($enumDir)) {
            mkdir($enumDir, 0755, true);
        }

        $cases = collect($items)
            ->map(function (array $item) use ($backingType): string {
                $value = $this->phpScalar($item['value'], $backingType);
                return "    case {$item['case']} = {$value};";
            })
            ->implode(PHP_EOL);

        $labels = collect($items)
            ->map(function (array $item): string {
                $label = $this->phpString((string) $item['label']);
                return "            self::{$item['case']} => {$label},";
            })
            ->implode(PHP_EOL);

        $content = <<<PHP
<?php

namespace App\Enums;

enum {$enumName}: {$backingType}
{
{$cases}

    public function label(): string
    {
        return match (\$this) {
{$labels}
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return array_map(
            static fn (self \$case): array => [
                'label' => \$case->label(),
                'value' => \$case->value,
            ],
            self::cases()
        );
    }
}
PHP;

        file_put_contents($enumDir . '/' . $enumName . '.php', $content . PHP_EOL);
    }

    private function syncModelCast(string $modelClass, string $field, string $enumName): ?string
    {
        $modelClass = trim($modelClass, '\\');
        if (!str_contains($modelClass, '\\')) {
            $modelClass = 'App\\Models\\' . $modelClass;
        }

        if (!str_starts_with($modelClass, 'App\\')) {
            return "Skipped model cast sync for {$modelClass}: only App namespace is supported.";
        }

        $relativePath = str_replace(['App\\', '\\'], ['', '/'], $modelClass) . '.php';
        $modelFile = app_path($relativePath);

        if (!file_exists($modelFile)) {
            return "Skipped model cast sync for {$modelClass}: file not found.";
        }

        $content = file_get_contents($modelFile);
        if ($content === false) {
            return "Skipped model cast sync for {$modelClass}: unable to read file.";
        }

        $castLine = "'{$field}' => \\App\\Enums\\{$enumName}::class,";
        $updated = $content;

        $pattern = '/protected function casts\(\): array\s*\{\s*return \[(.*?)\];\s*\}/s';
        if (preg_match($pattern, $content, $matches) === 1) {
            $inner = $matches[1];
            $fieldPattern = "/'".preg_quote($field, '/')."'\\s*=>\\s*[^,\\n]+,?/";

            if (preg_match($fieldPattern, $inner) === 1) {
                $updatedInner = preg_replace($fieldPattern, $castLine, $inner);
            } else {
                $updatedInner = rtrim($inner);
                if ($updatedInner !== '' && !str_ends_with($updatedInner, PHP_EOL)) {
                    $updatedInner .= PHP_EOL;
                }

                $updatedInner .= '            ' . $castLine . PHP_EOL . '        ';
            }

            $replacement = "protected function casts(): array\n    {\n        return [{$updatedInner}];\n    }";
            $updated = preg_replace($pattern, $replacement, $content, 1) ?? $content;
        } else {
            $insert = "\n    protected function casts(): array\n    {\n        return [\n            {$castLine}\n        ];\n    }\n";
            $closingPos = strrpos($content, '}');
            if ($closingPos === false) {
                return "Skipped model cast sync for {$modelClass}: could not detect class ending.";
            }

            $updated = substr($content, 0, $closingPos) . $insert . "}\n";
        }

        if ($updated !== $content) {
            file_put_contents($modelFile, $updated);
            return "Synced model cast: {$modelClass}::{$field}";
        }

        return "Model cast already synced: {$modelClass}::{$field}";
    }

    private function writeFrontendExports(string $targetFile, array $frontendExports): void
    {
        $directory = dirname($targetFile);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $existing = file_exists($targetFile) ? file_get_contents($targetFile) : '';
        if ($existing === false) {
            $existing = '';
        }

        $startMarker = '// <auto-generated-enum-options>';
        $endMarker = '// </auto-generated-enum-options>';

        $block = $this->buildFrontendBlock($frontendExports, $startMarker, $endMarker);

        if (str_contains($existing, $startMarker) && str_contains($existing, $endMarker)) {
            $pattern = '/'.preg_quote($startMarker, '/').'.*?'.preg_quote($endMarker, '/').'/s';
            $updated = preg_replace($pattern, $block, $existing, 1) ?? $existing;
        } else {
            $trimmed = rtrim($existing);
            $prefix = $trimmed === '' ? '' : $trimmed . PHP_EOL . PHP_EOL;
            $updated = $prefix . $block . PHP_EOL;
        }

        file_put_contents($targetFile, $updated);
    }

    private function buildFrontendBlock(array $frontendExports, string $startMarker, string $endMarker): string
    {
        $lines = [
            $startMarker,
            '// Generated by: php artisan enums:sync',
            '',
            'export type EnumOption<T extends string | number = string> = {',
            '  label: string;',
            '  value: T;',
            '};',
            '',
        ];

        foreach ($frontendExports as $export) {
            $enumName = (string) $export['enum'];
            $exportName = (string) $export['export'];
            $getterName = 'get' . $enumName . 'Options';
            $typeName = $enumName . 'Value';

            $lines[] = "export const {$exportName} = Object.freeze([";
            foreach ((array) $export['items'] as $item) {
                $label = $this->tsString((string) $item['label']);
                $value = $this->tsScalar($item['value']);
                $lines[] = "  { label: {$label}, value: {$value} },";
            }
            $lines[] = '] as const);';
            $lines[] = '';
            $lines[] = "export const {$getterName} = () => {$exportName};";
            $lines[] = "export type {$typeName} = (typeof {$exportName})[number]['value'];";
            $lines[] = '';
            $lines[] = "export const {$enumName} = Object.freeze({";
            foreach ((array) $export['items'] as $item) {
                $case = (string) $item['case'];
                $value = $this->tsScalar($item['value']);
                $lines[] = "  {$case}: {$value},";
            }
            $lines[] = "} as const) satisfies Record<string, {$typeName}>;";
            $lines[] = '';
        }

        $lines[] = $endMarker;

        return implode(PHP_EOL, $lines);
    }

    private function resolvePath(string $path): string
    {
        if (str_starts_with($path, '/')) {
            return $path;
        }

        return base_path($path);
    }

    private function phpScalar(mixed $value, string $backingType): string
    {
        if ($backingType === 'int') {
            return (string) (int) $value;
        }

        return $this->phpString((string) $value);
    }

    private function phpString(string $value): string
    {
        $escaped = addcslashes($value, "\\'");
        return "'{$escaped}'";
    }

    private function tsScalar(mixed $value): string
    {
        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return $this->tsString((string) $value);
    }

    private function tsString(string $value): string
    {
        $escaped = str_replace(['\\', "'"], ['\\\\', "\\'"], $value);
        return "'{$escaped}'";
    }
}

