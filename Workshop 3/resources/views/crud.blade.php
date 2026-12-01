
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student & Course Management</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        header {
            background: #172554;
            color: white;
            padding: 25px 7%;
        }
        header h1 { margin: 0 0 8px; }
        header p { margin: 0; color: #cbd5e1; }
        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
        }
        button {
            border: 0;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }
        .tab { background: white; color: #334155; }
        .tab.active { background: #2563eb; color: white; }
        .panel {
            background: white;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 2px 8px #0000000d;
        }
        h2 { margin-top: 0; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font: inherit;
        }
        textarea { resize: vertical; min-height: 75px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; }
        .field.full { grid-column: 1 / -1; }
        .primary { background: #2563eb; color: white; }
        .secondary { background: #64748b; color: white; }
        .danger { background: #dc2626; color: white; }
        .edit { background: #dbeafe; color: #1d4ed8; }
        .actions { display: flex; gap: 7px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            text-align: left;
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        th { background: #f8fafc; }
        .message { margin: 12px 0; color: #dc2626; }
        .hidden { display: none; }
        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        @media(max-width: 650px) {
            .form-grid { grid-template-columns: 1fr; }
            .field.full { grid-column: auto; }
            .section-title { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>

<header>
    <h1>Student & Course Management</h1>
    <p>Manage students and courses using Laravel CRUD API</p>
</header>

<main>
    <div class="tabs">
        <button class="tab active" onclick="showTab('students', this)">Students</button>
        <button class="tab" onclick="showTab('courses', this)">Courses</button>
    </div>

    <!-- STUDENTS -->
    <section id="students">
        <div class="panel">
            <h2 id="student-heading">Add New Student</h2>
            <form id="student-form">
                <input type="hidden" id="student-id">

                <div class="form-grid">
                    <div>
                        <label>Full Name *</label>
                        <input id="student-name" required maxlength="255">
                    </div>
                    <div>
                        <label>Email *</label>
                        <input id="student-email" type="email" required>
                    </div>
                    <div>
                        <label>Phone *</label>
                        <input id="student-phone" required maxlength="20">
                    </div>
                    <div>
                        <label>Date of Birth</label>
                        <input id="student-dob" type="date">
                    </div>
                    <div class="field full">
                        <label>Address</label>
                        <textarea id="student-address"></textarea>
                    </div>
                </div>

                <p id="student-error" class="message"></p>
                <button class="primary" type="submit">Save Student</button>
                <button class="secondary hidden" type="button" id="student-cancel" onclick="resetStudent()">Cancel Edit</button>
            </form>
        </div>

        <div class="panel">
            <div class="section-title">
                <h2>Student Records</h2>
                <button class="secondary" onclick="loadStudents()">Refresh</button>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Name</th><th>Email</th>
                            <th>Phone</th><th>Age</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table">
                        <tr><td colspan="6">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- COURSES -->
    <section id="courses" class="hidden">
        <div class="panel">
            <h2 id="course-heading">Add New Course</h2>
            <form id="course-form">
                <input type="hidden" id="course-id">

                <div class="form-grid">
                    <div>
                        <label>Course Name *</label>
                        <input id="course-name" required maxlength="255">
                    </div>
                    <div>
                        <label>Duration *</label>
                        <input id="course-duration" placeholder="e.g. 6 Months" required>
                    </div>
                    <div>
                        <label>Fee *</label>
                        <input id="course-fee" type="number" min="0" step="0.01" required>
                    </div>
                    <div class="field full">
                        <label>Description</label>
                        <textarea id="course-description"></textarea>
                    </div>
                </div>

                <p id="course-error" class="message"></p>
                <button class="primary" type="submit">Save Course</button>
                <button class="secondary hidden" type="button" id="course-cancel" onclick="resetCourse()">Cancel Edit</button>
            </form>
        </div>

        <div class="panel">
            <div class="section-title">
                <h2>Course Records</h2>
                <button class="secondary" onclick="loadCourses()">Refresh</button>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Name</th><th>Duration</th>
                            <th>Fee</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-table">
                        <tr><td colspan="5">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<script>
const API = '/api';

async function request(url, method = 'GET', data = null) {
    const options = {
        method,
        headers: { 'Accept': 'application/json' }
    };

    if (data) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);

    if (!response.ok) {
        const error = await response.json().catch(() => ({}));
        if (response.status === 422 && error.errors) {
            throw new Error(Object.values(error.errors).flat().join('\n'));
        }
        throw new Error(error.message || `Request failed (${response.status})`);
    }

    if (response.status === 204) return null;

    return response.json();
}

function showTab(tab, button) {
    document.getElementById('students').classList.toggle('hidden', tab !== 'students');
    document.getElementById('courses').classList.toggle('hidden', tab !== 'courses');

    document.querySelectorAll('.tab').forEach(b => b.classList.remove('active'));
    button.classList.add('active');
}

function safe(value) {
    const element = document.createElement('span');
    element.textContent = value ?? '';
    return element.innerHTML;
}

// STUDENTS

async function loadStudents() {
    const table = document.getElementById('student-table');
    table.innerHTML = '<tr><td colspan="6">Loading...</td></tr>';

    try {
        const result = await request(`${API}/students`);
        const students = result.data ?? [];

        table.innerHTML = students.length ? students.map(s => `
            <tr>
                <td>${s.id}</td>
                <td>${safe(s.name)}</td>
                <td>${safe(s.email)}</td>
                <td>${safe(s.phone)}</td>
                <td>${s.age ?? '-'}</td>
                <td>
                    <div class="actions">
                        <button class="edit" onclick="editStudent(${s.id})">Edit</button>
                        <button class="danger" onclick="deleteStudent(${s.id})">Delete</button>
                    </div>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="6">No students found.</td></tr>';
    } catch (error) {
        table.innerHTML = `<tr><td colspan="6">${safe(error.message)}</td></tr>`;
    }
}

document.getElementById('student-form').addEventListener('submit', async e => {
    e.preventDefault();

    const id = document.getElementById('student-id').value;
    const data = {
        name: document.getElementById('student-name').value,
        email: document.getElementById('student-email').value,
        phone: document.getElementById('student-phone').value,
        address: document.getElementById('student-address').value || null,
        date_of_birth: document.getElementById('student-dob').value || null
    };

    try {
        await request(`${API}/students${id ? '/' + id : ''}`, id ? 'PUT' : 'POST', data);
        resetStudent();
        loadStudents();
        alert(id ? 'Student updated successfully!' : 'Student created successfully!');
    } catch (error) {
        document.getElementById('student-error').textContent = error.message;
    }
});

async function editStudent(id) {
    try {
        const result = await request(`${API}/students/${id}`);
        const s = result.data;

        document.getElementById('student-id').value = s.id;
        document.getElementById('student-name').value = s.name;
        document.getElementById('student-email').value = s.email;
        document.getElementById('student-phone').value = s.phone;
        document.getElementById('student-address').value = s.address ?? '';
        document.getElementById('student-dob').value = s.date_of_birth ?? '';

        document.getElementById('student-heading').textContent = 'Edit Student';
        document.getElementById('student-cancel').classList.remove('hidden');
        document.getElementById('student-form').scrollIntoView({ behavior: 'smooth' });
    } catch (error) {
        alert(error.message);
    }
}

async function deleteStudent(id) {
    if (!confirm('Are you sure you want to delete this student?')) return;

    try {
        await request(`${API}/students/${id}`, 'DELETE');
        loadStudents();
        alert('Student deleted successfully!');
    } catch (error) {
        alert(error.message);
    }
}

function resetStudent() {
    document.getElementById('student-form').reset();
    document.getElementById('student-id').value = '';
    document.getElementById('student-heading').textContent = 'Add New Student';
    document.getElementById('student-cancel').classList.add('hidden');
    document.getElementById('student-error').textContent = '';
}

// COURSES

async function loadCourses() {
    const table = document.getElementById('course-table');
    table.innerHTML = '<tr><td colspan="5">Loading...</td></tr>';

    try {
        const result = await request(`${API}/courses`);
        const courses = result.data ?? [];

        table.innerHTML = courses.length ? courses.map(c => `
            <tr>
                <td>${c.id}</td>
                <td>${safe(c.name)}</td>
                <td>${safe(c.duration)}</td>
                <td>${safe(c.fee)}</td>
                <td>
                    <div class="actions">
                        <button class="edit" onclick="editCourse(${c.id})">Edit</button>
                        <button class="danger" onclick="deleteCourse(${c.id})">Delete</button>
                    </div>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="5">No courses found.</td></tr>';
    } catch (error) {
        table.innerHTML = `<tr><td colspan="5">${safe(error.message)}</td></tr>`;
    }
}

document.getElementById('course-form').addEventListener('submit', async e => {
    e.preventDefault();

    const id = document.getElementById('course-id').value;
    const data = {
        name: document.getElementById('course-name').value,
        duration: document.getElementById('course-duration').value,
        fee: document.getElementById('course-fee').value,
        description: document.getElementById('course-description').value || null
    };

    try {
        await request(`${API}/courses${id ? '/' + id : ''}`, id ? 'PUT' : 'POST', data);
        resetCourse();
        loadCourses();
        alert(id ? 'Course updated successfully!' : 'Course created successfully!');
    } catch (error) {
        document.getElementById('course-error').textContent = error.message;
    }
});

async function editCourse(id) {
    try {
        const result = await request(`${API}/courses/${id}`);
        const c = result.data;

        document.getElementById('course-id').value = c.id;
        document.getElementById('course-name').value = c.name;
        document.getElementById('course-duration').value = c.duration;
        document.getElementById('course-fee').value = c.fee;
        document.getElementById('course-description').value = c.description ?? '';

        document.getElementById('course-heading').textContent = 'Edit Course';
        document.getElementById('course-cancel').classList.remove('hidden');
        document.getElementById('course-form').scrollIntoView({ behavior: 'smooth' });
    } catch (error) {
        alert(error.message);
    }
}

async function deleteCourse(id) {
    if (!confirm('Are you sure you want to delete this course?')) return;

    try {
        await request(`${API}/courses/${id}`, 'DELETE');
        loadCourses();
        alert('Course deleted successfully!');
    } catch (error) {
        alert(error.message);
    }
}

function resetCourse() {
    document.getElementById('course-form').reset();
    document.getElementById('course-id').value = '';
    document.getElementById('course-heading').textContent = 'Add New Course';
    document.getElementById('course-cancel').classList.add('hidden');
    document.getElementById('course-error').textContent = '';
}

// Load data when the page opens
loadStudents();
loadCourses();
</script>

</body>
</html>

