/* 宠爱康宠物诊所官网 · 后台交互 */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var module = window.ADMIN_MODULE || '';
  var fields = window.ADMIN_FIELDS || [];
  var rows = window.ADMIN_ROWS || [];
  var doctors = window.ADMIN_DOCTORS || [];
  var toastTimer = null;

  function toast(msg, isErr) {
    var el = $('#adminToast');
    if (!el) return;
    el.textContent = msg;
    el.className = 'admin-toast show' + (isErr ? ' err' : '');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { el.className = 'admin-toast'; }, 2500);
  }

  function post(params, file) {
    var fd = new FormData();
    fd.append('_token', window.ADMIN_CSRF || '');
    fd.append('m', module);
    Object.keys(params).forEach(function (k) { fd.append(k, params[k]); });
    if (file) fd.append('file', file);
    return fetch('/backend/ajax.php', { method: 'POST', body: fd }).then(function (r) { return r.json(); });
  }

  /* ---------- 移动端侧栏 ---------- */
  var menuBtn = $('#adminMenuBtn'), side = $('#adminSide');
  if (menuBtn && side) menuBtn.addEventListener('click', function () { side.classList.toggle('open'); });

  /* ---------- 左侧菜单分组折叠 / 展开 ---------- */
  $$('[data-nav-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var group = btn.closest('.admin-nav-group');
      if (!group) return;
      var open = group.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  /* ---------- 站点设置保存 ---------- */
  var configForm = $('#configForm');
  if (configForm) {
    configForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(configForm);
      fd.append('_token', window.ADMIN_CSRF || '');
      fd.append('act', 'config_save');
      fd.append('m', 'config');
      fetch('/backend/ajax.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          toast(res.msg || '保存完成', !res.ok);
          var oldTheme = window.ADMIN_THEME || '';
          var newTheme = fd.get('cfg[site_theme]');
          if (res.ok && newTheme && newTheme !== oldTheme) {
            window.ADMIN_THEME = newTheme;
            setTimeout(function () { location.reload(); }, 700);
          }
        });
    });
  }

  /* ---------- 手机端按钮组折叠：站点设置 / SEO / 关于我们标签 ---------- */
  $$('.about-tabs, .seo-tabs, .cfg-tabs').forEach(function (bar) {
    var items = $$('a', bar);
    if (items.length < 3) return;
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'tab-toggle';
    btn.setAttribute('aria-expanded', 'true');
    btn.setAttribute('aria-label', '收起标签');
    btn.innerHTML = '<span>收起</span><svg viewBox="0 0 1024 1024" width="11" height="11" aria-hidden="true"><path fill="currentColor" d="M512 674.3 213.5 375.8l60.1-60.1L512 554.1l238.4-238.4 60.1 60.1z"/></svg>';
    function apply(collapsed) {
      bar.classList.toggle('is-collapsed', collapsed);
      btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
      btn.setAttribute('aria-label', collapsed ? '展开全部标签' : '收起标签');
      var txt = btn.querySelector('span'), svg = btn.querySelector('svg');
      if (txt) txt.textContent = collapsed ? '更多' : '收起';
      if (svg) svg.style.transform = collapsed ? '' : 'rotate(180deg)';
    }
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      apply(!bar.classList.contains('is-collapsed'));
    });
    bar.appendChild(btn);
    bar.addEventListener('click', function (e) {
      var a = e.target && e.target.closest ? e.target.closest('a') : null;
      if (!a || !bar.contains(a)) return;
      if (window.matchMedia && window.matchMedia('(max-width:600px)').matches) setTimeout(function () { apply(true); }, 0);
    });
    apply(false);
  });

  if (!module) return;

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
    });
  }

  function buildField(f, val) {
    var req = f.required ? ' <em>*</em>' : '';
    var tip = f.tip ? '<small class="field-tip">' + esc(f.tip) + '</small>' : '';
    var full = ['editor', 'textarea', 'image'].indexOf(f.type) >= 0 ? ' full' : '';
    var h = '<div class="form-item' + full + '"><label>' + esc(f.label) + req + '</label>';
    switch (f.type) {
      case 'textarea':
        h += '<textarea name="' + esc(f.name) + '" rows="3">' + esc(val) + '</textarea>';
        break;
      case 'editor':
        h += '<div class="we-editor"><div class="we-toolbar"></div><div class="we-body"></div><textarea name="' + esc(f.name) + '" class="we-value" hidden>' + esc(val) + '</textarea></div>';
        break;
      case 'image':
        h += '<div class="image-field"><input type="text" name="' + esc(f.name) + '" class="img-url" value="' + esc(val) + '" placeholder="图片路径，或点击上传"><label class="img-upload-btn">上传图片<input type="file" class="img-upload-input" accept="image/*" hidden></label></div><div class="img-preview">' + (val ? '<img src="' + esc(val) + '" alt="">' : '<span>暂无图片</span>') + '</div>';
        break;
      case 'select':
        h += '<select name="' + esc(f.name) + '">';
        Object.keys(f.options).forEach(function (k) {
          h += '<option value="' + esc(k) + '"' + (String(val) === String(k) ? ' selected' : '') + '>' + esc(f.options[k]) + '</option>';
        });
        h += '</select>';
        break;
      case 'status':
        h += '<select name="' + esc(f.name) + '"><option value="1"' + (String(val) !== '0' ? ' selected' : '') + '>显示 / 启用</option><option value="0"' + (String(val) === '0' ? ' selected' : '') + '>隐藏 / 停用</option></select>';
        break;
      case 'doctors':
        h += '<select name="' + esc(f.name) + '"><option value="0">未指定</option>';
        doctors.forEach(function (d) {
          h += '<option value="' + d.id + '"' + (Number(val) === Number(d.id) ? ' selected' : '') + '>' + esc(d.name) + '</option>';
        });
        h += '</select>';
        break;
      case 'number':
        h += '<input type="number" name="' + esc(f.name) + '" value="' + esc(val !== undefined && val !== null ? val : (f.default || 0)) + '">';
        break;
      case 'date':
        h += '<input type="date" name="' + esc(f.name) + '" value="' + esc(val || (f.default_today ? new Date().toISOString().slice(0, 10) : '')) + '">';
        break;
      default:
        h += '<input type="text" name="' + esc(f.name) + '" value="' + esc(val) + '"' + (f.required ? ' required' : '') + '>';
    }
    return h + tip + '</div>';
  }

  /* ---------- WangEditor 富文本编辑器管理 ---------- */
  var weInstances = [];
  function toEditorHtml(val) {
    val = String(val == null ? '' : val);
    if (!val.trim()) return '';
    // 历史纯文本内容自动转为段落，避免换行丢失
    if (!/<\s*[a-z][^>]*>/i.test(val)) {
      return val.split(/\r?\n/).filter(function (s) { return s.trim() !== ''; }).map(function (s) {
        return '<p>' + esc(s.trim()) + '</p>';
      }).join('');
    }
    return val;
  }
  function destroyWangEditors() {
    weInstances.forEach(function (item) {
      try { item.editor.destroy(); } catch (e) {}
    });
    weInstances = [];
  }
  function initWangEditors(root) {
    if (typeof window.wangEditor === 'undefined') return;
    var wraps = Array.prototype.slice.call(root.querySelectorAll('.we-editor'));
    wraps.forEach(function (wrap) {
      var ta = wrap.querySelector('.we-value');
      var tb = wrap.querySelector('.we-toolbar');
      var bd = wrap.querySelector('.we-body');
      var editor = new window.wangEditor(tb, bd);
      editor.config.focus = false;
      editor.config.zIndex = 10;
      editor.config.height = 250;
      editor.config.menus = [
        'head', 'bold', 'fontSize', 'fontName', 'italic', 'underline', 'strikeThrough',
        'foreColor', 'backColor', 'link', 'list', 'justify', 'quote', 'image', 'table', 'undo', 'redo'
      ];
      editor.config.fontNames = ['微软雅黑', '宋体', '黑体', '楷体', 'Arial', 'Verdana', 'Times New Roman'];
      editor.config.pasteFilterStyle = true;
      editor.config.customUploadImg = function (files, insert) {
        Array.prototype.slice.call(files).forEach(function (file) {
          var fd = new FormData();
          fd.append('act', 'upload');
          fd.append('m', module || 'services');
          fd.append('_token', window.ADMIN_CSRF || '');
          fd.append('file', file);
          fetch('/backend/ajax.php', { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
              if (res.ok && res.url) insert(res.url);
              else toast(res.msg || '图片上传失败', true);
            })
            .catch(function () { toast('图片上传请求失败，请重试', true); });
        });
      };
      editor.create();
      editor.txt.html(toEditorHtml(ta.value));
      weInstances.push({ editor: editor, textarea: ta });
    });
  }
  function syncWangEditors() {
    for (var i = 0; i < weInstances.length; i++) {
      var item = weInstances[i];
      var html = item.editor.txt.html() || '';
      var plain = (item.editor.txt.text() || '').replace(/\s+/g, '');
      if (!plain && !/<img\b/i.test(html) && !/<table\b/i.test(html)) html = '';
      item.textarea.value = html;
      var fname = item.textarea.getAttribute('name');
      var fdef = fields.find(function (f) { return f.name === fname; });
      if (fdef && fdef.required && html === '') {
        toast('请填写：' + fdef.label, true);
        try { item.editor.focus(); } catch (e) {}
        return false;
      }
    }
    return true;
  }

  var editModal = $('#editModal'), editForm = $('#editForm'), editFields = $('#editFields'), editTitle = $('#editModalTitle');
  function openEdit(id) {
    var row = rows.find(function (r) { return Number(r.id) === Number(id); });
    if (!row) return;
    destroyWangEditors();
    editTitle.textContent = '编辑 · ' + (row.title || row.name || row.customer_name || '#' + id);
    editForm.querySelector('[name="id"]').value = id;
    var em = $('#editModule');
    if (em) em.value = row.module || window.ADMIN_CAT_TAB || '';
    editFields.innerHTML = fields.map(function (f) { return buildField(f, row[f.name]); }).join('');
    editModal.classList.add('open');
    initWangEditors(editFields);
  }
  function closeEdit() {
    if (editModal) editModal.classList.remove('open');
    destroyWangEditors();
  }

  var btnAdd = $('#btnAdd');
  if (btnAdd) btnAdd.addEventListener('click', function () {
    destroyWangEditors();
    editTitle.textContent = '新增内容';
    editForm.querySelector('[name="id"]').value = '0';
    var emAdd = $('#editModule');
    if (emAdd) emAdd.value = window.ADMIN_CAT_TAB || '';
    editFields.innerHTML = fields.map(function (f) { return buildField(f, f.default !== undefined ? f.default : ''); }).join('');
    editModal.classList.add('open');
    initWangEditors(editFields);
  });
  $$('[data-close-modal]').forEach(function (el) { el.addEventListener('click', closeEdit); });
  $$('[data-edit-row]').forEach(function (el) { el.addEventListener('click', function () { openEdit(el.dataset.editRow); }); });

  if (editForm) editForm.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!syncWangEditors()) return;
    var fd = new FormData(editForm);
    fd.append('_token', window.ADMIN_CSRF || '');
    fd.append('act', 'save');
    fd.append('m', module);
    fetch('/backend/ajax.php', { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(function (res) { toast(res.msg || '保存完成', !res.ok); if (res.ok) setTimeout(function () { location.reload(); }, 600); });
  });

  /* ---------- 图片上传与富文本快捷按钮（事件委托） ---------- */
  document.addEventListener('change', function (e) {
    if (!e.target.classList.contains('img-upload-input')) return;
    var file = e.target.files[0];
    if (!file) return;
    var box = e.target.closest('.form-item');
    post({ act: 'upload' }, file).then(function (res) {
      if (!res.ok) { toast(res.msg || '上传失败', true); return; }
      var input = box.querySelector('.img-url');
      input.value = res.url;
      box.querySelector('.img-preview').innerHTML = '<img src="' + esc(res.url) + '" alt="">';
      toast('图片上传成功');
    });
  });


  /* ---------- 列表操作 ---------- */
  $$('[data-toggle-status]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      post({ act: 'toggle', id: btn.dataset.toggleStatus, status: btn.dataset.status })
        .then(function (res) { toast(res.msg || '已更新', !res.ok); if (res.ok) setTimeout(function () { location.reload(); }, 400); });
    });
  });
  $$('[data-del-row]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!confirm('确定要删除这条记录吗？删除后不可恢复。')) return;
      post({ act: 'delete', id: btn.dataset.delRow })
        .then(function (res) { toast(res.msg || '删除完成', !res.ok); if (res.ok) setTimeout(function () { location.reload(); }, 400); });
    });
  });
  $$('[data-biz-status]').forEach(function (sel) {
    sel.addEventListener('change', function () {
      post({ act: 'biz_status', id: sel.dataset.bizStatus, status: sel.value })
        .then(function (res) { toast(res.msg || '状态已更新', !res.ok); if (res.ok) setTimeout(function () { location.reload(); }, 400); });
    });
  });
  $$('.sort-input').forEach(function (inp) {
    inp.addEventListener('change', function () {
      post({ act: 'sort', id: inp.dataset.sortId, sort: inp.value })
        .then(function (res) { toast(res.msg || '排序已更新', !res.ok); });
    });
  });

  /* ---------- 业务详情弹窗 ---------- */
  var viewModal = $('#viewModal'), viewContent = $('#viewContent');
  $$('[data-view-row]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var row = rows.find(function (r) { return Number(r.id) === Number(btn.dataset.viewRow); });
      if (!row) return;
      var labels = { name: '姓名', phone: '电话', email: '邮箱', pet_name: '爱宠昵称', pet_type: '宠物类型',
        service_name: '预约服务', appointment_date: '预约日期', appointment_time: '预约时段',
        message: '描述 / 留言', note: '备注', subject: '咨询主题', content: '内容',
        job_title: '应聘岗位', resume_file: '简历附件', created_at: '提交时间', status: '状态' };
      var h = '<dl>';
      Object.keys(labels).forEach(function (k) {
        if (row[k] === undefined || row[k] === '' || row[k] === null) return;
        var v = esc(row[k]);
        if (k === 'resume_file') v = '<a href="' + v + '" target="_blank" style="color:var(--pri)">下载简历文件</a>';
        h += '<dt>' + labels[k] + '</dt><dd>' + v + '</dd>';
      });
      h += '</dl>';
      viewContent.innerHTML = h;
      viewModal.classList.add('open');
    });
  });
  $$('[data-close-view]').forEach(function (el) { el.addEventListener('click', function () { viewModal.classList.remove('open'); }); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeEdit(); if (viewModal) viewModal.classList.remove('open'); }
  });
})();
