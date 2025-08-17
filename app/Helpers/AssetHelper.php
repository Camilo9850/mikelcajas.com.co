<?php

if (! function_exists('fontawesome_css')) {
    /**
     * Genera el tag link para FontAwesome CSS
     *
     * @return string
     */
    function fontawesome_css()
    {
        $config = config('assets.fontawesome');

        return sprintf(
            '<link rel="stylesheet" href="%s" integrity="%s" crossorigin="%s" referrerpolicy="%s" />',
            $config['css_url'],
            $config['integrity'],
            $config['crossorigin'],
            $config['referrerpolicy']
        );
    }
}

if (! function_exists('bootstrap_css')) {
    /**
     * Genera el tag link para Bootstrap CSS desde CDN
     *
     * @return string
     */
    function bootstrap_css()
    {
        $config = config('assets.bootstrap');

        return sprintf(
            '<link href="%s" rel="stylesheet" crossorigin="anonymous">',
            $config['css_url']
        );
    }
}

if (! function_exists('jquery_js')) {
    /**
     * Genera el tag script para jQuery desde CDN
     *
     * @return string
     */
    function jquery_js()
    {
        $config = config('assets.jquery');

        return sprintf(
            '<script src="%s" crossorigin="anonymous"></script>',
            $config['js_url']
        );
    }
}

if (! function_exists('asset_version')) {
    /**
     * Agrega versión a los assets locales para cache busting
     *
     * @param  string  $path
     * @return string
     */
    function asset_version($path)
    {
        $version = config('app.version', '1.0.0');

        return asset($path).'?v='.$version;
    }
}
