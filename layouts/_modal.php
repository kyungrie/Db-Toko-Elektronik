<div id="formModal" style="display:none;position:fixed;z-index:9998;inset:0;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;" onclick="if(event.target===this)closeFormModal()">
    <div style="background:#fff;border-radius:12px;max-width:600px;width:90%;max-height:90vh;overflow-y:auto;padding:24px;position:relative;">
        <button onclick="closeFormModal()" style="position:absolute;right:16px;top:16px;border:none;background:var(--danger);color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:18px;line-height:32px;text-align:center;">&times;</button>
        <div id="formContent"></div>
    </div>
</div>
<script>
function openFormModal(url) {
    document.getElementById('formModal').style.display = 'flex';
    document.getElementById('formContent').innerHTML = '<div style="text-align:center;padding:40px;"><i class="fa-solid fa-spinner fa-spin" style="font-size:32px;color:var(--text-muted);"></i></div>';
    fetch(url + (url.includes('?') ? '&' : '?') + 'modal=1')
        .then(r => r.text())
        .then(h => document.getElementById('formContent').innerHTML = h);
}
function closeFormModal() {
    document.getElementById('formModal').style.display = 'none';
}
document.addEventListener('submit', function(e) {
    if (e.target.closest('#formContent form')) {
        e.preventDefault();
        var form = e.target;
        var fd = new FormData(form);
        fetch(form.action, { method: 'POST', body: fd, redirect: 'manual' })
            .then(function(resp) {
                if (resp.type === 'opaqueredirect') { closeFormModal(); window.location.reload(); }
                else { resp.text().then(function(h) { document.getElementById('formContent').innerHTML = h; }); }
            });
    }
});
</script>
