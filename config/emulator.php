<?php
/**
 * Emulator Configuration (Play! WebAssembly Build)
 */
return [
    'emulator_name' => 'Play! PS2 Emulator',
    'version' => '0.9.5-wasm',
    'core_path' => '/assets/emulator/Play.js',
    'wasm_path' => '/assets/emulator/Play.wasm',
    'worker_path' => '/assets/emulator/emulator-worker.js',
    'max_save_slots' => 3,
    'supported_extensions' => ['iso', 'bin', 'img', 'zso']
];
