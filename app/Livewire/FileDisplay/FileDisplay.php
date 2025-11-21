<?php

namespace App\Livewire\FileDisplay;

use Livewire\Component;

class FileDisplay extends Component
{
    public function displayFileBe($path, $filename)
    {
        $url = storage_path('app/private/' . $path . '/' . $filename);
        return response()->file($url);
    }

    public function displayFileFe($path, $filename)
    {
        $url = storage_path('app/private/' . $path . '/' . $filename);
        return response()->file($url);
    }

    public function downloadFile( $path, $filename ) {
        $url = storage_path( 'app/private/' . $path . '/' . $filename );
        return response()->download( $url );
    }

    public function render() {
        return <<<'HTML'
        <div>
        <!-- If your happiness depends on money, you will never be happy with yourself. -->
        <p>Your content here</p>
        </div>
        HTML;
    }
}
