<!DOCTYPE html>
<html lang="lv">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bibliotēka</title>
<style>
* { box-sizing: border-box; margin: 0; }
body { font-family: system-ui, sans-serif; background: #f5f5f5; color: #222; }
nav { background: #1a1a2e; padding: 1rem 2rem; display: flex; gap: 1rem; align-items: center; }
nav a { color: #eee; text-decoration: none; padding: .5rem 1rem; border-radius: 6px; cursor: pointer; }
nav a:hover, nav a.active { background: #16213e; }
nav .spacer { flex: 1; }
nav .user-info { color: #aaa; font-size: .875rem; }
nav .logout { color: #f88; cursor: pointer; }
main { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
.page { display: none; }
.page.active { display: block; }
h1 { margin-bottom: 1rem; }
table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
th, td { padding: .75rem; text-align: left; border-bottom: 1px solid #eee; }
th { background: #f8f9fa; font-weight: 600; }
.btn { display: inline-block; padding: .4rem .8rem; border: none; border-radius: 6px; cursor: pointer; font-size: .875rem; }
.btn-primary { background: #0d6efd; color: #fff; }
.btn-danger { background: #dc3545; color: #fff; }
.btn-success { background: #198754; color: #fff; }
.btn-sm { padding: .25rem .5rem; font-size: .75rem; }
.modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); align-items: center; justify-content: center; z-index: 100; }
.modal.open { display: flex; }
.modal-body { background: #fff; padding: 2rem; border-radius: 12px; min-width: 360px; max-width: 500px; }
.modal-body h2 { margin-bottom: 1rem; }
.form-group { margin-bottom: 1rem; }
.form-group label { display: block; margin-bottom: .25rem; font-weight: 500; }
.form-group input, .form-group select { width: 100%; padding: .5rem; border: 1px solid #ccc; border-radius: 6px; font-size: .875rem; }
.form-actions { display: flex; gap: .5rem; justify-content: flex-end; margin-top: 1.5rem; }
.toast { position: fixed; bottom: 2rem; right: 2rem; background: #198754; color: #fff; padding: .75rem 1.5rem; border-radius: 8px; opacity: 0; transition: opacity .3s; z-index: 200; }
.toast.show { opacity: 1; }
.toast.error { background: #dc3545; }
.actions { display: flex; gap: .5rem; justify-content: flex-end; margin-bottom: 1rem; }
.empty { text-align: center; padding: 2rem; color: #888; }
.loading { text-align: center; padding: 2rem; color: #888; }
#auth-screen { max-width: 400px; margin: 4rem auto; padding: 2rem; background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
#auth-screen h1 { text-align: center; }
#auth-screen .form-actions { justify-content: center; }
#auth-screen .form-actions .btn { width: 100%; padding: .75rem; }
#auth-screen p { text-align: center; margin-top: 1rem; color: #0d6efd; cursor: pointer; }
</style>
</head>
<body>
<nav id="main-nav" style="display:none">
<a href="#" class="active" data-page="books">Grāmatas</a>
<a href="#" data-page="readers">Lasītāji</a>
<a href="#" data-page="borrowings">Aizņēmumi</a>
<a href="#" data-page="logs">Žurnāls</a>
<a href="#" data-page="overdue">Kavētie</a>
<span class="spacer"></span>
<span class="user-info" id="user-info"></span>
<span class="logout" onclick="logout()">→ Iziet</span>
</nav>

<div id="auth-screen">
<h1 id="auth-title">Pieslēgties</h1>
<div class="form-group"><label>Vārds</label><input id="a-name" placeholder="Vārds"></div>
<div class="form-group"><label>E-pasts</label><input id="a-email" type="email" placeholder="epasts@example.com"></div>
<div class="form-group"><label>Parole</label><input id="a-password" type="password" placeholder="Parole"></div>
<div class="form-actions"><button class="btn btn-primary" id="auth-btn">Pieslēgties</button></div>
<p id="auth-toggle">Nav konta? Reģistrēties</p>
</div>

<main id="main-app" style="display:none">
<div id="page-books" class="page active">
<h1>Grāmatas</h1>
<div class="actions"><button class="btn btn-primary" data-action="add-book">+ Grāmata</button></div>
<table><thead><tr><th>Nosaukums</th><th>ISBN</th><th>Pieejami</th><th></th></tr></thead><tbody id="books-tbody"></tbody></table>
</div>
<div id="page-readers" class="page">
<h1>Lasītāji</h1>
<div class="actions"><button class="btn btn-primary" data-action="add-reader">+ Lasītājs</button></div>
<table><thead><tr><th>Vārds</th><th>E-pasts</th><th></th></tr></thead><tbody id="readers-tbody"></tbody></table>
</div>
<div id="page-borrowings" class="page">
<h1>Aizņēmumi</h1>
<div class="actions"><button class="btn btn-success" data-action="add-borrowing">+ Aizņemties</button></div>
<table><thead><tr><th>Grāmata</th><th>Lasītājs</th><th>Aizņemts</th><th>Atdots</th><th></th></tr></thead><tbody id="borrowings-tbody"></tbody></table>
</div>
<div id="page-logs" class="page">
<h1>Žurnāls</h1>
<table><thead><tr><th>Grāmata</th><th>Vecais skaits</th><th>Jaunais skaits</th><th>Laiks</th></tr></thead><tbody id="logs-tbody"></tbody></table>
</div>
<div id="page-overdue" class="page">
<h1>Kavētie aizņēmumi</h1>
<table><thead><tr><th>Grāmata</th><th>ISBN</th><th>Lasītājs</th><th>Aizņemts</th><th>Kavējums (dienas)</th></tr></thead><tbody id="overdue-tbody"></tbody></table>
</div>
</main>

<div id="modal" class="modal">
<div class="modal-body">
<h2 id="modal-title"></h2>
<form id="modal-form" onsubmit="return false">
<div class="form-group"><label>Nosaukums</label><input name="title" id="f-title"></div>
<div class="form-group"><label>ISBN</label><input name="isbn" id="f-isbn"></div>
<div class="form-group"><label>Pieejamie eksemplāri</label><input name="available_copies" id="f-copies" type="number" min="0"></div>
<div class="form-group"><label>Vārds</label><input name="name" id="f-name"></div>
<div class="form-group"><label>E-pasts</label><input name="email" id="f-email"></div>
<div class="form-group"><label>Grāmata</label><select id="f-book"></select></div>
<div class="form-group"><label>Lasītājs</label><select id="f-reader"></select></div>
<div class="form-actions">
<button type="button" class="btn" onclick="closeModal()">Atcelt</button>
<button type="button" class="btn btn-primary" id="modal-save-btn">Saglabāt</button>
</div>
</form>
</div>
</div>

<div id="comments-modal" class="modal">
<div class="modal-body" style="max-width:600px">
<h2 id="comments-modal-title">Komentāri</h2>
<div id="comments-list" style="max-height:300px;overflow-y:auto;margin-bottom:1rem"></div>
<div style="display:flex;gap:.5rem">
<textarea id="comment-input" style="flex:1;padding:.5rem;border:1px solid #ccc;border-radius:6px;font-size:.875rem;resize:vertical" rows="2" placeholder="Rakstīt komentāru..."></textarea>
<button class="btn btn-primary" id="comment-submit-btn" style="align-self:flex-end">→</button>
</div>
<div class="form-actions" style="margin-top:.5rem">
<button type="button" class="btn" onclick="closeCommentsModal()">Aizvērt</button>
</div>
</div>
</div>

<div id="toast" class="toast"></div>

<script>
const API = '/api';
let token = localStorage.getItem('token');
let editingId = null;
let booksCache = [];
let readersCache = [];

function _(id) { return document.getElementById(id); }

function showToast(msg, error) {
  const t = _('toast'); t.textContent = msg; t.className = 'toast show' + (error ? ' error' : '');
  setTimeout(() => t.classList.remove('show'), 2500);
}

function api(method, url, body) {
  const headers = { 'Accept': 'application/json' };
  if (token) headers['Authorization'] = 'Bearer ' + token;
  if (body) headers['Content-Type'] = 'application/json';
  return fetch(API + url, { method, headers, body: body ? JSON.stringify(body) : undefined })
    .then(async r => {
      const text = await r.text();
      const data = text ? JSON.parse(text) : {};
      if (!r.ok) throw data.message || JSON.stringify(data);
      return data;
    });
}

function showApp(user) {
  _('auth-screen').style.display = 'none';
  _('main-app').style.display = '';
  _('main-nav').style.display = 'flex';
  _('user-info').textContent = user ? user.email : '';
  loadBooks();
}
function showAuth() { _('auth-screen').style.display = ''; _('main-app').style.display = 'none'; _('main-nav').style.display = 'none'; }
function logout() { token = null; localStorage.removeItem('token'); showAuth(); }

let isRegister = false;
_('auth-toggle').onclick = () => {
  isRegister = !isRegister;
  _('auth-title').textContent = isRegister ? 'Reģistrēties' : 'Pieslēgties';
  _('auth-btn').textContent = isRegister ? 'Reģistrēties' : 'Pieslēgties';
  _('auth-toggle').textContent = isRegister ? 'Ir konts? Pieslēgties' : 'Nav konta? Reģistrēties';
  _('a-name').style.display = isRegister ? '' : 'none';
};
_('auth-btn').onclick = async () => {
  const email = _('a-email').value, password = _('a-password').value;
  if (isRegister) {
    const name = _('a-name').value;
    if (!name) { showToast('Ievadiet vārdu', true); return; }
    try {
      const res = await api('POST', '/register', { name, email, password });
      token = res.token; localStorage.setItem('token', token); showApp(res.user);
    } catch(e) { showToast(e, true); }
  } else {
    try {
      const res = await api('POST', '/login', { email, password });
      token = res.token; localStorage.setItem('token', token); showApp(res.user);
    } catch(e) { showToast(e, true); }
  }
};

if (token) {
  api('GET', '/user').then(r => showApp(r)).catch(() => { token = null; showAuth(); });
} else { showAuth(); }

function closeModal() { _('modal').classList.remove('open'); editingId = null; }
function closeCommentsModal() { _('comments-modal').classList.remove('open'); }

let commentTarget = null;

function openComments(type, id, label) {
  commentTarget = { type, id };
  _('comments-modal-title').textContent = 'Komentāri: ' + esc(label);
  loadComments();
  _('comments-modal').classList.add('open');
}

async function loadComments() {
  if (!commentTarget) return;
  try {
    const url = '/comments?commentable_type=' + encodeURIComponent('App\\Models\\' + commentTarget.type) + '&commentable_id=' + commentTarget.id;
    const data = await api('GET', url);
    _('comments-list').innerHTML = data.length
      ? data.map(c => '<div style="background:#f8f9fa;padding:.5rem .75rem;border-radius:6px;margin-bottom:.5rem"><div style="font-size:.75rem;color:#888;margin-bottom:.25rem">' + esc(c.user?.name||'') + ' — ' + (c.created_at||'') + '</div><div>' + esc(c.content) + '</div></div>').join('')
      : '<div class="empty">Nav komentāru</div>';
  } catch(e) { _('comments-list').innerHTML = '<div class="empty">Kļūda ielādējot</div>'; }
}

_('comment-submit-btn').onclick = async () => {
  if (!commentTarget) return;
  const input = _('comment-input');
  const content = input.value.trim();
  if (!content) return;
  try {
    await api('POST', '/comments', { commentable_type: 'App\\Models\\' + commentTarget.type, commentable_id: commentTarget.id, content });
    input.value = '';
    loadComments();
    showToast('Komentārs pievienots');
  } catch(e) { showToast(e, true); }
};

function showForm(fields) {
  document.querySelectorAll('#modal-form .form-group').forEach(g => g.style.display = 'none');
  fields.forEach(f => { const el = _('f-' + f); if (el) el.closest('.form-group').style.display = ''; });
}

function openBookModal(data) {
  editingId = data ? data.id : null;
  _('modal-title').textContent = editingId ? 'Rediģēt grāmatu' : 'Jauna grāmata';
  showForm(['title', 'isbn', 'copies']);
  _('f-title').value = data ? data.title : '';
  _('f-isbn').value = data ? data.isbn : '';
  _('f-copies').value = data ? data.available_copies : 0;
  _('modal-save-btn').onclick = saveBook;
  _('modal').classList.add('open');
}

function openReaderModal(data) {
  editingId = data ? data.id : null;
  _('modal-title').textContent = editingId ? 'Rediģēt lasītāju' : 'Jauns lasītājs';
  showForm(['name', 'email']);
  _('f-name').value = data ? data.name : '';
  _('f-email').value = data ? data.email : '';
  _('modal-save-btn').onclick = saveReader;
  _('modal').classList.add('open');
}

async function saveBook() {
  const body = { title: _('f-title').value, isbn: _('f-isbn').value, available_copies: +_('f-copies').value };
  try {
    editingId ? await api('PUT', '/books/' + editingId, body) : await api('POST', '/books', body);
    closeModal(); loadBooks(); showToast(editingId ? 'Grāmata atjaunināta' : 'Grāmata izveidota');
  } catch(e) { showToast(e, true); }
}

async function saveReader() {
  const body = { name: _('f-name').value, email: _('f-email').value };
  try {
    editingId ? await api('PUT', '/readers/' + editingId, body) : await api('POST', '/readers', body);
    closeModal(); loadReaders(); showToast(editingId ? 'Lasītājs atjaunināts' : 'Lasītājs izveidots');
  } catch(e) { showToast(e, true); }
}

async function loadBooks() {
  try {
    booksCache = await api('GET', '/books');
    _('books-tbody').innerHTML = booksCache.length ? booksCache.map((b,i) => `<tr><td>${esc(b.title)}</td><td>${esc(b.isbn)}</td><td>${b.available_copies}</td><td><button class="btn btn-sm btn-primary edit-book" data-idx="${i}">✎</button> <button class="btn btn-sm btn-danger delete-book" data-id="${b.id}">✕</button> <button class="btn btn-sm comments-book" data-idx="${i}">Koment${b.comments_count > 0 ? ' ('+b.comments_count+')' : ''}</button></td></tr>`).join('') : '<tr><td colspan="4" class="empty">Nav grāmatu</td></tr>';
  } catch(e) { _('books-tbody').innerHTML = '<tr><td colspan="4" class="loading">Kļūda</td></tr>'; }
}

async function loadReaders() {
  try {
    readersCache = await api('GET', '/readers');
    _('readers-tbody').innerHTML = readersCache.length ? readersCache.map((r,i) => `<tr><td>${esc(r.name)}</td><td>${esc(r.email)}</td><td><button class="btn btn-sm btn-primary edit-reader" data-idx="${i}">✎</button> <button class="btn btn-sm btn-danger delete-reader" data-id="${r.id}">✕</button> <button class="btn btn-sm comments-reader" data-idx="${i}">Koment${r.comments_count > 0 ? ' ('+r.comments_count+')' : ''}</button></td></tr>`).join('') : '<tr><td colspan="3" class="empty">Nav lasītāju</td></tr>';
  } catch(e) { _('readers-tbody').innerHTML = '<tr><td colspan="3" class="loading">Kļūda</td></tr>'; }
}

async function loadBorrowings() {
  try {
    const data = await api('GET', '/borrowings');
    _('borrowings-tbody').innerHTML = data.length ? data.map(b => `<tr><td>${esc(b.book?.title||'')}</td><td>${esc(b.reader?.name||'')}</td><td>${b.borrowed_at}</td><td>${b.returned_at||'-'}</td><td>${!b.returned_at ? `<button class="btn btn-sm btn-success return-book" data-id="${b.id}">↩</button>` : ''}</td></tr>`).join('') : '<tr><td colspan="5" class="empty">Nav aizņēmumu</td></tr>';
  } catch(e) { _('borrowings-tbody').innerHTML = '<tr><td colspan="5" class="loading">Kļūda</td></tr>'; }
}

async function loadLogs() {
  try {
    const data = await api('GET', '/book-logs');
    _('logs-tbody').innerHTML = data.length ? data.map(l => `<tr><td>${esc(l.book?.title||'')}</td><td>${l.old_copies}</td><td>${l.new_copies}</td><td>${l.changed_at}</td></tr>`).join('') : '<tr><td colspan="4" class="empty">Nav ierakstu</td></tr>';
  } catch(e) { _('logs-tbody').innerHTML = '<tr><td colspan="4" class="loading">Kļūda</td></tr>'; }
}

async function loadOverdue() {
  try {
    const data = await api('GET', '/overdue-borrowings');
    _('overdue-tbody').innerHTML = data.length ? data.map(o => `<tr><td>${esc(o.book_title)}</td><td>${esc(o.isbn)}</td><td>${esc(o.reader_name)} (${esc(o.reader_email)})</td><td>${o.borrowed_at}</td><td>${o.days_overdue}</td></tr>`).join('') : '<tr><td colspan="5" class="empty">Nav kavētu aizņēmumu</td></tr>';
  } catch(e) { _('overdue-tbody').innerHTML = '<tr><td colspan="5" class="loading">Kļūda</td></tr>'; }
}

function esc(s) { const d=document.createElement('div'); d.textContent=s; return d.innerHTML; }

document.addEventListener('click', e => {
  const btn = e.target.closest('button');
  if (!btn) return;

  if (btn.classList.contains('edit-book')) {
    const idx = +btn.dataset.idx;
    openBookModal(booksCache[idx]);
    return;
  }
  if (btn.classList.contains('delete-book')) {
    const id = +btn.dataset.id;
    if (!confirm('Dzēst grāmatu?')) return;
    api('DELETE', '/books/' + id).then(() => { loadBooks(); showToast('Grāmata dzēsta'); }).catch(e => showToast(e, true));
    return;
  }
  if (btn.classList.contains('edit-reader')) {
    const idx = +btn.dataset.idx;
    openReaderModal(readersCache[idx]);
    return;
  }
  if (btn.classList.contains('delete-reader')) {
    const id = +btn.dataset.id;
    if (!confirm('Dzēst lasītāju?')) return;
    api('DELETE', '/readers/' + id).then(() => { loadReaders(); showToast('Lasītājs dzēsts'); }).catch(e => showToast(e, true));
    return;
  }
  if (btn.classList.contains('return-book')) {
    const id = +btn.dataset.id;
    api('PUT', '/borrowings/' + id + '/return').then(() => { loadBorrowings(); showToast('Grāmata atdota'); }).catch(e => showToast(e, true));
    return;
  }
  if (btn.classList.contains('comments-book')) {
    const b = booksCache[+btn.dataset.idx];
    openComments('Book', b.id, b.title);
    return;
  }
  if (btn.classList.contains('comments-reader')) {
    const r = readersCache[+btn.dataset.idx];
    openComments('Reader', r.id, r.name);
    return;
  }
  if (btn.dataset.action === 'add-book') { openBookModal(); return; }
  if (btn.dataset.action === 'add-reader') { openReaderModal(); return; }
  if (btn.dataset.action === 'add-borrowing') {
    Promise.all([api('GET','/books'), api('GET','/readers')]).then(([books, readers]) => {
      editingId = null;
      _('modal-title').textContent = 'Aizņemties grāmatu';
      showForm(['book', 'reader']);
      _('f-book').innerHTML = books.map(b => `<option value="${b.id}">${esc(b.title)} (${b.available_copies})</option>`).join('');
      _('f-reader').innerHTML = readers.map(r => `<option value="${r.id}">${esc(r.name)}</option>`).join('');
      _('modal-save-btn').onclick = async () => {
        try {
          await api('POST', '/borrowings/borrow', { book_id: +_('f-book').value, reader_id: +_('f-reader').value });
          closeModal(); loadBorrowings(); loadBooks(); showToast('Grāmata aizņemta');
        } catch(e) { showToast(e, true); }
      };
      _('modal').classList.add('open');
    }).catch(e => showToast(e, true));
    return;
  }
});

document.querySelectorAll('nav a').forEach(a => {
  a.addEventListener('click', e => {
    e.preventDefault();
    document.querySelectorAll('nav a').forEach(x => x.classList.remove('active'));
    a.classList.add('active');
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    _('page-' + a.dataset.page).classList.add('active');
    if (a.dataset.page === 'books') loadBooks();
    if (a.dataset.page === 'readers') loadReaders();
    if (a.dataset.page === 'borrowings') loadBorrowings();
    if (a.dataset.page === 'logs') loadLogs();
    if (a.dataset.page === 'overdue') loadOverdue();
  });
});
</script>
</body>
</html>
