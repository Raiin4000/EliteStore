</main>
<footer class="footer mt-12">
    <div class="max-w-7xl mx-auto px-4">
        <p><strong>EliteStore PHP</strong> &mdash; Loja de Pokémon, Itens da PokéMart e Moderação</p>
        <p class="footer-sub">Sprites oficiais dos jogos e artworks via PokéAPI com sessão PHP integrada.</p>
    </div>
</footer>
<script>
function handleSpriteFallback(img, labelText = 'SPRITE') {
    if (img.dataset.fallbackDone) return;
    img.dataset.fallbackDone = '1';
    const safeLabel = encodeURIComponent((img.alt || labelText).slice(0, 12));
    img.src = `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120"><rect width="120" height="120" rx="20" fill="%23f1f5f9"/><circle cx="60" cy="52" r="26" fill="none" stroke="%23ef4444" stroke-width="4"/><line x1="34" y1="52" x2="86" y2="52" stroke="%23ef4444" stroke-width="3"/><circle cx="60" cy="52" r="7" fill="%23f1f5f9" stroke="%231e293b" stroke-width="3"/><text x="60" y="102" text-anchor="middle" fill="%23475569" font-family="sans-serif" font-size="11" font-weight="bold">${safeLabel}</text></svg>`;
}
</script>
</body>
</html>
