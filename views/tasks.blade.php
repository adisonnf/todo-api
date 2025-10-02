<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Todo List</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 2rem auto; }
        input, textarea, button { padding: 0.5rem; margin: 0.2rem 0; width: 100%; }
        li { margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; }
        .task-content { flex: 1; cursor: default; }
    </style>
</head>
<body>

<h1>Todo List</h1>

<input type="text" id="title" placeholder="Название задачи">
<textarea id="content" placeholder="Содержимое задачи"></textarea>
<button onclick="addTask()">Добавить задачу</button>

<h2>Список задач</h2>
<ul id="tasks"></ul>

<script>
const API_URL_GET = '/api/todo/gets';
const API_URL_STORE = '/api/todo/store';
const API_URL_DELETE = '/api/todo/delete';

// Загружаем все задачи
async function fetchTasks() {
    try {
        const res = await fetch(API_URL_GET);
        const tasks = await res.json();
        const list = document.getElementById('tasks');
        list.innerHTML = '';
        tasks.forEach(task => {
            const li = document.createElement('li');

            const span = document.createElement('span');
            span.className = 'task-content';
            span.textContent = `${task.title}: ${task.content}`;
            li.appendChild(span);

            const deleteBtn = document.createElement('button');
            deleteBtn.textContent = '✗';
            deleteBtn.onclick = () => deleteTask(task.id);
            li.appendChild(deleteBtn);

            list.appendChild(li);
        });
    } catch (err) {
        console.error(err);
        alert('Не удалось получить задачи. Проверьте API.');
    }
}

// Добавление новой задачи
async function addTask() {
    const title = document.getElementById('title').value.trim();
    const content = document.getElementById('content').value.trim();

    if (!title) return alert('Введите название задачи');

    try {
        const res = await fetch(API_URL_STORE, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ title, content })
        });

        if (!res.ok) {
            const errText = await res.text();
            console.error('Ошибка сервера:', errText);
            alert('Ошибка при добавлении задачи');
            return;
        }

        const data = await res.json();
        console.log('Добавлено:', data);

        document.getElementById('title').value = '';
        document.getElementById('content').value = '';
        fetchTasks();
    } catch (err) {
        console.error(err);
        alert('Не удалось добавить задачу');
    }
}

// Удаление задачи
async function deleteTask(id) {
    try {
        await fetch(`${API_URL_DELETE}/${id}`, { method: 'DELETE' });
        fetchTasks();
    } catch (err) {
        console.error(err);
        alert('Не удалось удалить задачу');
    }
}

// Загружаем задачи при открытии страницы
fetchTasks();
</script>

</body>
</html>
