let users = [];
        
        if (typeof BX24 !== 'undefined') {
            BX24.init(function() {
                BX24.fitWindow();
                init();
            });
        } else {
            init();
        }
        
        function init() {
            loadUsers();
            loadIncidents();
            document.getElementById('incident-form').addEventListener('submit', createIncident);
            document.getElementById('edit-form').addEventListener('submit', saveEdit);
        }
        
        function loadUsers() {
            fetch('/itsm-app/api/get-users.php')
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.users) {
                        users = data.users;
                        updateSelects();
                    }
                });
        }
        
        function updateSelects() {
            const opts = '<option value="">Выберите</option>' + 
                users.map(u => `<option value="${u.ID}">${u.NAME || u.EMAIL}</option>`).join('');
            
            document.querySelector('#incident-form select').innerHTML = opts;
            document.getElementById('edit-assignee').innerHTML = opts;
        }
        
        function createIncident(e) {
            e.preventDefault();
            const data = Object.fromEntries(new FormData(e.target));
            
            const btn = e.target.querySelector('button');
            btn.disabled = true;
            btn.textContent = 'Создание...';
            
            fetch('/itsm-app/api/create-incident.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(r => r.json())
            .then(result => {
                if (result.success) {
                    showMessage('Создан!', 'success');
                    e.target.reset();
                    loadIncidents();
                } else {
                    showMessage(result.error, 'error');
                }
            })
            .catch(err => showMessage(err.message, 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Создать';
            });
        }
        
        function loadIncidents() {
            fetch('/itsm-app/api/list-incidents.php')
                .then(r => r.json())
                .then(data => {
                    const list = document.getElementById('incidents-list');
                    
                    if (data.success && data.incidents && data.incidents.length > 0) {
                        list.innerHTML = data.incidents.map(inc => `
                            <div class="incident-item status-${inc.status}">
                                <div class="incident-header">
                                    <h3 class="incident-title">${inc.title}</h3>
                                    <span class="badge priority-${inc.priority}">${inc.priority}</span>
                                </div>
                                ${inc.description ? `<p class="incident-desc">${inc.description}</p>` : ''}
                                <div class="incident-meta">
                                    ID: ${inc.id} | Исполнитель: ${inc.assignee_id} | ${formatDate(inc.created_at)}
                                </div>
                                <span class="badge status-${inc.status}">${inc.status}</span>
                                <div style="margin-top: 10px;">
                                    <button class="btn-small" onclick="openModal(${inc.id})">Изменить</button>
                                </div>
                            </div>
                        `).join('');
                    } else {
                        list.innerHTML = '<div class="no-incidents">Нет инцидентов</div>';
                    }
                });
        }
        
        function openModal(id) {
            fetch('/itsm-app/api/list-incidents.php')
                .then(r => r.json())
                .then(data => {
                    const inc = data.incidents.find(i => i.id == id);
                    if (inc) {
                        document.getElementById('edit-id').value = inc.id;
                        document.getElementById('edit-title').value = inc.title;
                        document.getElementById('edit-description').value = inc.description || '';
                        document.getElementById('edit-assignee').value = inc.assignee_id;
                        document.getElementById('edit-status').value = inc.status;
                        document.getElementById('edit-priority').value = inc.priority;
                        document.getElementById('edit-modal').classList.add('active');
                    }
                });
        }
        
        function closeModal() {
            document.getElementById('edit-modal').classList.remove('active');
        }
        
        function saveEdit(e) {
            e.preventDefault();
            const data = Object.fromEntries(new FormData(e.target));
            data.id = parseInt(data.id);
            
            const btn = e.target.querySelector('button');
            btn.disabled = true;
            btn.textContent = 'Сохранение...';
            
            fetch('/itsm-app/api/update-incident.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(r => r.json())
            .then(result => {
                if (result.success) {
                    showMessage('Сохранено!', 'success');
                    closeModal();
                    loadIncidents();
                } else {
                    showMessage(result.error, 'error');
                }
            })
            .catch(err => showMessage(err.message, 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Сохранить';
            });
        }
        
        function showMessage(text, type) {
            const div = document.createElement('div');
            div.className = `alert alert-${type}`;
            div.textContent = text;
            
            const container = document.getElementById('form-message');
            container.innerHTML = '';
            container.appendChild(div);
            
            setTimeout(() => div.remove(), 3000);
        }
        
        function formatDate(str) {
            return new Date(str).toLocaleString('ru-RU', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
        
        document.getElementById('edit-modal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });