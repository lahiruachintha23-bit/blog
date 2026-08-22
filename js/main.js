/**
 * Frontend JavaScript for Blog Application
 * Handles mobile navbar toggling, markdown rendering, and live editor preview
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Toggle
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            // Toggle hamburger icon between bars and X
            const icon = navToggle.querySelector('i');
            if (icon.classList.contains('fa-bars')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-xmark');
            } else {
                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
            }
        });
    }

    // Configure marked.js options
    if (typeof marked !== 'undefined') {
        marked.setOptions({
            gfm: true,
            breaks: true,
            sanitize: false, // Set false to render HTML tags if needed, or true to escape. Since users write Markdown, we let marked process standard GFM.
            headerIds: true,
            mangle: false
        });
    }

    // 2. Render Single Post Markdown
    const markdownSource = document.getElementById('markdown-source');
    const postContent = document.getElementById('post-content');

    if (markdownSource && postContent && typeof marked !== 'undefined') {
        // Decode HTML entities from the template content
        const rawMarkdown = markdownSource.innerHTML;
        // Parse markdown to HTML
        postContent.innerHTML = marked.parse(rawMarkdown);
    }

    // 3. Live Editor Markdown Preview
    const mdEditor = document.getElementById('markdown-editor');
    const previewContainer = document.getElementById('preview-container');

    if (mdEditor && previewContainer && typeof marked !== 'undefined') {
        // Function to update preview
        const updatePreview = () => {
            const editorText = mdEditor.value;
            if (editorText.trim() === '') {
                previewContainer.innerHTML = '<p style="color: var(--text-muted); font-style: italic;">Nothing to preview yet...</p>';
            } else {
                previewContainer.innerHTML = marked.parse(editorText);
            }
        };

        // Update preview on input events
        mdEditor.addEventListener('input', updatePreview);

        // Initial render on page load (important for edit mode)
        updatePreview();
    }

    // 4. Delete Confirmation Dialog
    const deleteForms = document.querySelectorAll('.delete-confirm-form');
    deleteForms.forEach(form => {
        form.addEventListener('submit', (event) => {
            const confirmDelete = confirm('Are you sure you want to permanently delete this blog post? This action cannot be undone.');
            if (!confirmDelete) {
                event.preventDefault(); // Stop form submission
            }
        });
    });
});
