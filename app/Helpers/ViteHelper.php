<?php

if (!function_exists('vite_assets')) {
    /**
     * Helper untuk load Vite assets dengan fallback
     */
    function vite_assets(array $assets = []): string
    {
        $manifestPath = public_path('build/manifest.json');
        
        if (!file_exists($manifestPath)) {
            // Fallback ke CDN Tailwind
            return '<script src="https://cdn.tailwindcss.com"></script>';
        }
        
        try {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            
            if (json_last_error() !== JSON_ERROR_NONE || !$manifest) {
                return '<script src="https://cdn.tailwindcss.com"></script>';
            }
            
            // Jika manifest valid, gunakan @vite (akan dihandle oleh blade)
            return '';
        } catch (\Exception $e) {
            return '<script src="https://cdn.tailwindcss.com"></script>';
        }
    }
}


