import './bootstrap';

/**
 * AMORA APP JS
 * Global interaction helper
 */

document.addEventListener("DOMContentLoaded", () => {

    // Auto counter textarea (prompt, lyrics, dll)
    document.querySelectorAll("textarea[maxlength]").forEach(textarea => {
        const max = textarea.getAttribute("maxlength");
        const counter = textarea.nextElementSibling;

        if (!counter) return;

        

        textarea.addEventListener("input", () => {
            counter.innerText = `${textarea.value.length} / ${max}`;
        });
    });

    // Konfirmasi delete (playlist, lyric, user)
    document.querySelectorAll("[data-confirm]").forEach(btn => {
        btn.addEventListener("click", e => {
            if (!confirm("Yakin ingin menghapus data ini?")) {
                e.preventDefault();
            }
        });
    });

});
