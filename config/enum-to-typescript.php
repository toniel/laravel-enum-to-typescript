<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Source Directory
    |--------------------------------------------------------------------------
    |
    | The directory where your PHP enums are located. This is usually
    | `app/Enums` in a standard Laravel application.
    |
    */
    'source_dir' => 'app/Enums',

    /*
    |--------------------------------------------------------------------------
    | Destination Directory
    |--------------------------------------------------------------------------
    |
    | The directory where the generated TypeScript enums will be placed.
    | This is often `resources/ts/Enums` in projects using Vue or React.
    |
    */
    'dest_dir' => 'resources/ts/Enums',
    
    /*
    |--------------------------------------------------------------------------
    | Filename Case
    |--------------------------------------------------------------------------
    |
    | The case for the generated TypeScript enum filenames.
    | Supported values: "PascalCase", "kebab-case".
    |
    */
    'filename_case' => 'PascalCase',

    /*
    |--------------------------------------------------------------------------
    | Output Strategy
    |--------------------------------------------------------------------------
    |
    | Defines how the TypeScript enums are generated.
    | Supported values: "multiple_files", "single_file".
    |
    */
    'output_strategy' => 'multiple_files',

    /*
    |--------------------------------------------------------------------------
    | Single File Name
    |--------------------------------------------------------------------------
    |
    | When using the "single_file" output strategy, this will be the name
    | of the generated TypeScript file (without the .ts extension).
    |
    */
    'single_file_name' => 'enums',
];
