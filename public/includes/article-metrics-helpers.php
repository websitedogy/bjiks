<?php

require_once __DIR__ . '/url-helpers.php';

if (!function_exists('bjiks_inject_article_metrics')) {
    function bjiks_inject_article_metrics(string $pageContent, int $issueId, bool $isPublic = true): string
    {
        $pageContent = preg_replace(
            '~\s*const storageBase\s*=\s*"bjiks_metrics_[^"]*";.*?window\.registerBJIKSDownload\s*=\s*function\s*\(\)\s*\{.*?\s*\};~s',
            '',
            $pageContent
        ) ?? $pageContent;
        $pageContent = str_replace('processLocalMetrics();', '', $pageContent);
        $pageContent = preg_replace(
            '~\s+onclick=(["\'])window\.registerBJIKSDownload\(\)\1~i',
            '',
            $pageContent
        ) ?? $pageContent;
        $pageContent = preg_replace_callback(
            '~(<span\b[^>]*\bid="(?:view-count|download-count)-[^"]*"[^>]*>).*?(</span>)~is',
            static function (array $matches): string {
                return $matches[1] . '0' . $matches[2];
            },
            $pageContent
        ) ?? $pageContent;
        $pageContent = preg_replace_callback(
            '~(<span\b[^>]*\bid="gs-citation-count-[^"]*"[^>]*>).*?(</span>)~is',
            static function (array $matches): string {
                return $matches[1] . '—' . $matches[2];
            },
            $pageContent
        ) ?? $pageContent;

        if (!$isPublic || $issueId <= 0) {
            return $pageContent;
        }

        $webBase = bjiks_web_base_path();
        $metricsUrl = ($webBase === '' ? '' : $webBase) . '/public/backend/article-metrics.php';
        $metricsScript = '<script>(function(){'
            . 'var endpoint=' . json_encode($metricsUrl, JSON_UNESCAPED_SLASHES) . ';'
            . 'var issueId=' . $issueId . ';'
            . 'function setCount(prefix,value){document.querySelectorAll("[id^="+JSON.stringify(prefix+"-")+"]").forEach(function(el){el.textContent=Number(value).toLocaleString();});}'
            . 'function showMetrics(data){setCount("view-count",data.view_count);setCount("download-count",data.download_count);}'
            . 'function loadMetrics(){fetch(endpoint+"?issue_id="+issueId,{credentials:"same-origin",cache:"no-store"})'
            . '.then(function(response){if(!response.ok)throw new Error("Metrics request failed ("+response.status+")");return response.json();})'
            . '.then(function(data){if(!data.ok)throw new Error(data.error||"Metrics request failed");showMetrics(data);})'
            . '.catch(function(error){console.error("Unable to load article metrics:",error);});}'
            . 'window.registerBJIKSDownload=function(){fetch(endpoint,{method:"POST",headers:{"Content-Type":"application/x-www-form-urlencoded"},'
            . 'body:new URLSearchParams({issue_id:String(issueId),action:"download"}),credentials:"same-origin",keepalive:true})'
            . '.then(function(response){if(!response.ok)throw new Error("Metrics request failed ("+response.status+")");return response.json();})'
            . '.then(function(data){if(!data.ok)throw new Error(data.error||"Metrics request failed");showMetrics(data);})'
            . '.catch(function(error){console.error("Unable to record article download:",error);});};'
            . 'document.querySelectorAll(".btn-download:not([onclick])").forEach(function(link){link.addEventListener("click",window.registerBJIKSDownload);});'
            . 'document.querySelectorAll("[id^=\\"gs-citation-count-\\"]").forEach(function(el){el.textContent="—";});'
            . 'loadMetrics();})();</script>';

        $bodyClose = strripos($pageContent, '</body>');
        if ($bodyClose !== false) {
            return substr_replace($pageContent, $metricsScript, $bodyClose, 0);
        }

        return $pageContent . $metricsScript;
    }
}
