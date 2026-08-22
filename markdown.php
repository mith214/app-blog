<?php
// Minimal Markdown renderer for common constructs (headings, bold, italics, links, code blocks, lists)
function render_markdown($text) {
    if ($text === null) return '';
    // Convert special HTML chars first
    $html = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    // Code blocks ```
    $html = preg_replace_callback('/```\n?(.*?)```/s', function($m){
        return '<pre><code>' . htmlspecialchars($m[1]) . '</code></pre>';
    }, $html);

    // Inline code `code`
    $html = preg_replace('/`([^`]+)`/', '<code>$1</code>', $html);

    // Headings
    $html = preg_replace('/^###### (.*)$/m', '<h6>$1</h6>', $html);
    $html = preg_replace('/^##### (.*)$/m', '<h5>$1</h5>', $html);
    $html = preg_replace('/^#### (.*)$/m', '<h4>$1</h4>', $html);
    $html = preg_replace('/^### (.*)$/m', '<h3>$1</h3>', $html);
    $html = preg_replace('/^## (.*)$/m', '<h2>$1</h2>', $html);
    $html = preg_replace('/^# (.*)$/m', '<h1>$1</h1>', $html);

    // Bold **text**
    $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);
    // Italic *text* or _text_
    $html = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $html);
    $html = preg_replace('/_(.*?)_/', '<em>$1</em>', $html);

    // Links [text](url)
    $html = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2" target="_blank" rel="noopener">$1</a>', $html);

    // unordered lists
    $html = preg_replace_callback('/(?:^|\n)(?:\* |- )(.*)(?:\n|$)/', function($m){
        $items = preg_split('/\n(?=(?:\* |- ))/', $m[0]);
        $out = "\n<ul>\n";
        foreach ($items as $it) {
            $it = preg_replace('/^(?:\* |- )/', '', trim($it));
            if ($it !== '') $out .= '<li>' . $it . '</li>\n';
        }
        $out .= '</ul>\n';
        return $out;
    }, $html);

    // Paragraphs & line breaks
    $html = preg_replace('/\r\n|\r/', "\n", $html);
    $blocks = preg_split('/\n{2,}/', $html);
    $out = '';
    foreach ($blocks as $b) {
        // preserve if block already contains block-level tags
        if (preg_match('/^\s*<(h\d|ul|ol|pre|blockquote|table)/', trim($b))) {
            $out .= $b . "\n";
        } else {
            $out .= '<p>' . nl2br(trim($b)) . '</p>\n';
        }
    }

    return $out;
}
?>