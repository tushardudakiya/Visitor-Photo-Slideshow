document.addEventListener('DOMContentLoaded', () => {
  const input = document.querySelector('#photos');
  const summary = document.querySelector('#fileSummary');
  if (input && summary) {
    input.addEventListener('change', () => {
      const files = Array.from(input.files || []);
      summary.textContent = files.length ? `${files.length} photo(s) selected.` : 'No photos selected.';
    });
  }
  const copy = document.querySelector('#copyCode');
  if (copy) copy.addEventListener('click', async () => {
    const value = document.querySelector('#recoveryCode')?.textContent.trim();
    if (!value) return;
    try { await navigator.clipboard.writeText(value); copy.textContent = 'Copied'; }
    catch { copy.textContent = 'Copy unavailable'; }
  });
  document.querySelectorAll('[data-confirm]').forEach(button => {
    button.addEventListener('click', event => {
      if (!confirm(button.dataset.confirm)) event.preventDefault();
    });
  });
});
