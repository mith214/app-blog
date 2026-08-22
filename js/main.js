// Frontend JS - small UX helpers: delete confirmations and composer interaction

document.addEventListener("DOMContentLoaded", () => {
    console.log("Blog app loaded");

    // Attach confirmation to delete forms
    document.querySelectorAll('form').forEach(form => {
        if (form.querySelector('input[name="action"][value="delete"]')) {
            form.addEventListener('submit', (e) => {
                if (!confirm('Are you sure you want to delete this post?')) {
                    e.preventDefault();
                }
            });
        }
    });

    // Make composer input navigate to editor on click
    document.querySelectorAll('.composer-input, .composer-avatar').forEach(el => {
        el.addEventListener('click', (e) => {
            const editor = document.querySelector('a[href="editor.php"]');
            if (editor) location.href = 'editor.php';
        });
    });

    // Live markdown preview in editor (simple client-side converter matching basic rules)
    const textarea = document.getElementById('content');
    const preview = document.getElementById('preview');
    if (textarea && preview) {
        const render = (text) => {
            if (!text) return '<p></p>';
            // basic sanitization
            const esc = (s) => s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
            let out = esc(text);
            // code blocks ```
            out = out.replace(/```\n?([\s\S]*?)```/g, '<pre><code>$1</code></pre>');
            // headings
            out = out.replace(/^# (.*)$/gm, '<h1>$1</h1>');
            out = out.replace(/^## (.*)$/gm, '<h2>$1</h2>');
            out = out.replace(/^### (.*)$/gm, '<h3>$1</h3>');
            // bold
            out = out.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            // italics
            out = out.replace(/\*(.*?)\*/g, '<em>$1</em>');
            // links
            out = out.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');
            // line breaks
            out = out.replace(/\n/g, '<br>');
            return out;
        };
        const update = () => preview.innerHTML = render(textarea.value);
        textarea.addEventListener('input', update);
        update();
    }
});
