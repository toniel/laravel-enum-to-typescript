<?php

namespace Toniel\LaravelEnumToTypeScript\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use PhpParser\Error;
use PhpParser\NodeTraverser;
use PhpParser\ParserFactory;
use Toniel\LaravelEnumToTypeScript\Visitors\EnumVisitor;

class EnumsToTypeScriptCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'typescript:transform-enum 
                            {--source= : The source directory for PHP enums.}
                            {--dest= : The destination directory for TypeScript enums.}
                            {--filename-case= : The case for the generated filename (PascalCase, kebab-case).}
                            {--strategy= : How to output the enums (single_file, multiple_files).}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Convert PHP enums to TypeScript enum files.';

    /**
     * Execute the console command.
     */
    public function handle(Filesystem $filesystem)
    {
        $this->info('Starting enum to TypeScript conversion...');

        $sourceDir = $this->option('source') ?: config('enum-to-typescript.source_dir');
        $destDir = $this->option('dest') ?: config('enum-to-typescript.dest_dir');
        $filenameCase = $this->option('filename-case') ?: config('enum-to-typescript.filename_case');
        $strategy = $this->option('strategy') ?: config('enum-to-typescript.output_strategy');

        if (!$filesystem->isDirectory($sourceDir)) {
            $this->error("Source directory `{$sourceDir}` not found.");
            return 1;
        }

        $filesystem->ensureDirectoryExists($destDir);

        $this->info("Scanning `{$sourceDir}` for PHP enums...");

        $parser = null;
        $parserFactory = new ParserFactory();
        if (method_exists($parserFactory, 'create')) {
            // For nikic/php-parser ^4.0
            $parser = $parserFactory->create(ParserFactory::PREFER_PHP7);
        } else {
            // For nikic/php-parser ^5.0
            $parser = new \PhpParser\Parser\Php7(new \PhpParser\Lexer());
        }
        $traverser = new NodeTraverser();
        $visitor = new EnumVisitor();
        $traverser->addVisitor($visitor);

        $files = $filesystem->allFiles($sourceDir);
        $convertedCount = 0;
        $allEnumsContent = [];

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            try {
                $ast = $parser->parse($file->getContents());
                $traverser->traverse($ast);
                $enums = $visitor->getEnums();

                if (empty($enums)) {
                    continue;
                }

                foreach ($enums as $enum) {
                    $tsEnum = $this->generateTypeScriptEnum($enum);
                    if ($strategy === 'single_file') {
                        $allEnumsContent[] = $tsEnum;
                    } else {
                        $filename = $this->generateFilename($enum['name'], $filenameCase);
                        $outputPath = "{$destDir}/{$filename}.ts";
                        
                        $filesystem->put($outputPath, $tsEnum);
                        $this->line("  <info>Converted:</info> {$enum['fqn']} -> <comment>{$outputPath}</comment>");
                    }
                    $convertedCount++;
                }

            } catch (Error $error) {
                $this->warn("Could not parse file {$file->getPathname()}: {$error->getMessage()}");
            }
        }

        if ($strategy === 'single_file' && $convertedCount > 0) {
            $singleFileName = config('enum-to-typescript.single_file_name', 'enums');
            $outputPath = "{$destDir}/{$singleFileName}.ts";
            $filesystem->put($outputPath, implode("\n", $allEnumsContent));
            $this->info("Successfully generated {$convertedCount} enums into a single file: {$outputPath}");
        } elseif ($strategy === 'multiple_files' && $convertedCount > 0) {
            $this->info("Successfully converted {$convertedCount} enums.");
        } else {
            $this->warn("No enums were found or converted in `{$sourceDir}`.");
        }
        
        return 0;
    }

    private function generateTypeScriptEnum(array $enum): string
    {
        $ts = "export enum {$enum['name']} {\n";
        foreach ($enum['cases'] as $name => $value) {
            $tsValue = is_string($value) ? "'{$value}'" : $value;
            $ts .= "  {$name} = {$tsValue},\n";
        }
        $ts .= "}\n";

        return $ts;
    }

    private function generateFilename(string $enumName, string $case): string
    {
        if ($case === 'kebab-case') {
            return strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $enumName));
        }
        
        // Default to PascalCase
        return $enumName;
    }
}
