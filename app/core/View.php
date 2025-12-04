<?php
/**
 * View Renderer Class
 * 
 * Handles view rendering with layout system and helper functions
 */

namespace App\Core;

use App\Utilities\Security;

class View
{
    private $basePath;
    private $layout = 'main';
    private $data = [];

    public function __construct()
    {
        $this->basePath = __DIR__ . '/../views/';
    }

    /**
     * Render view
     * 
     * @param string $viewName
     * @param array $data
     * @param string|null $layout
     * @return void
     */
    public function render(string $viewName, array $data = [], ?string $layout = null): void
    {
        $this->data = array_merge($this->data, $data);
        
        if ($layout !== null) {
            $this->layout = $layout;
        }

        $viewContent = $this->renderView($viewName);
        
        if ($this->layout) {
            $layoutContent = $this->renderLayout($this->layout);
            echo str_replace('{{content}}', $viewContent, $layoutContent);
        } else {
            echo $viewContent;
        }
    }

    /**
     * Render view file
     * 
     * @param string $viewName
     * @return string
     */
    private function renderView(string $viewName): string
    {
        $viewFile = $this->basePath . $viewName . '.php';
        
        if (!file_exists($viewFile)) {
            throw new \Exception("View file not found: {$viewName}");
        }

        // Make data available globally for partial() helper
        global $viewData;
        $viewData = $this->data;
        
        extract($this->data);
        ob_start();
        include $viewFile;
        $content = ob_get_clean();
        
        // Clear global
        unset($viewData);
        
        return $content;
    }

    /**
     * Render layout file
     * 
     * @param string $layoutName
     * @return string
     */
    private function renderLayout(string $layoutName): string
    {
        $layoutFile = $this->basePath . 'layouts/' . $layoutName . '.php';
        
        if (!file_exists($layoutFile)) {
            // If no layout, just return content placeholder
            return '{{content}}';
        }

        // Make data available globally for partial() helper
        global $viewData;
        $viewData = $this->data;
        
        extract($this->data);
        ob_start();
        include $layoutFile;
        $content = ob_get_clean();
        
        // Clear global
        unset($viewData);
        
        return $content;
    }

    /**
     * Include partial view
     * 
     * @param string $partialName
     * @param array $data
     * @return void
     */
    public function partial(string $partialName, array $data = []): void
    {
        $partialFile = $this->basePath . 'partials/' . $partialName . '.php';
        
        if (file_exists($partialFile)) {
            extract(array_merge($this->data, $data));
            include $partialFile;
        }
    }

    /**
     * Set layout
     * 
     * @param string $layout
     * @return void
     */
    public function setLayout(string $layout): void
    {
        $this->layout = $layout;
    }

    /**
     * Disable layout
     * 
     * @return void
     */
    public function noLayout(): void
    {
        $this->layout = null;
    }
}

