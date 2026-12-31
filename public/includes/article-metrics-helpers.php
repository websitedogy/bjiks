<?php

require_once __DIR__ . '/url-helpers.php';

if (!function_exists('bjiks_inject_article_metrics')) {
    function bjiks_inject_article_metrics(string $pageContent, int $issueId): string
    {
        if ($issueId <= 0) {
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
