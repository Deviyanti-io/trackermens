<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyCycle - Pencatat Menstruasi</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fff0f5;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #ff6fa0;
      color: white;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }
    .logo {
      text-align: left;
    }
    .logo h1 {
      margin: 0;
      font-size: 1.8em;
    }
    .logo p {
      margin: 5px 0 0;
      font-size: 1em;
    }
    nav {
      margin-top: 10px;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin-left: 15px;
      font-weight: bold;
      transition: color 0.3s ease;
    }
    nav a:hover {
      color: #ffdce7;
    }

    .container {
      padding: 30px 20px;
      max-width: 800px;
      margin: 30px auto;
      background-color: #ffffff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      border-radius: 12px;
    }

    h2 {
      color: #d6336c;
      margin-bottom: 20px;
    }
    label {
      font-weight: 600;
      margin-top: 15px;
      display: block;
      color: #444;
    }
    input, select, textarea, button {
      width: 100%;
      padding: 10px 12px;
      margin-top: 5px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1em;
      box-sizing: border-box;
    }
    button {
      background-color: #ff6fa0;
      color: white;
      border: none;
      font-weight: bold;
      transition: background 0.3s ease;
      cursor: pointer;
    }
    button:hover {
      background-color: #e05587;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 25px;
      border-radius: 8px;
      overflow: hidden;
    }
    th, td {
      border: 1px solid #f3c1d9;
      padding: 12px;
      text-align: left;
    }
    th {
      background-color: #ffc1d8;
      color: #5c1c32;
    }
    tr:nth-child(even) {
      background-color: #fff5f8;
    }

    .btn-delete, .btn-edit {
      padding: 6px 12px;
      font-size: 0.9em;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      color: white;
      transition: background 0.3s ease;
      margin-right: 6px;
    }
    .btn-delete {
      background-color: #e57373;
    }
    .btn-delete:hover {
      background-color: #d32f2f;
    }
    .btn-edit {
      background-color: #4a90e2;
    }
    .btn-edit:hover {
      background-color: #357abd;
    }

    .wawasan-btn {
      display: block;
      width: fit-content;
      margin: 40px auto 30px auto;
      padding: 12px 24px;
      background-color: #d6336c;
      color: white;
      border-radius: 8px;
      font-weight: bold;
      text-decoration: none;
      transition: background 0.3s ease;
    }
    .wawasan-btn:hover {
      background-color: #b52b59;
    }

    @media (max-width: 600px) {
      nav {
        width: 100%;
        text-align: center;
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <h1>MyCycle</h1>
      <p>Pencatat Menstruasi</p>
    </div>
    <nav>
        <a href="cover.html">Home</a>
        <a href="daftar.html">Daftar</a>
        <a href="halamanberanda.html">Welcome</a>
        <a href="depan.html">Menu</a>
        <a href="wawasan.html">Siklus</a>
    </nav>
  </header>

  <div class="container">
    <h2 id="formTitle">Tambah Catatan Baru</h2>
    <form id="cycleForm">
      <label for="startDate">Tanggal Mulai:</label>
      <input type="date" id="startDate" required />

      <label for="endDate">Tanggal Selesai:</label>
      <input type="date" id="endDate" required />

      <label for="flow">Aliran:</label>
      <select id="flow" required>
        <option value="">Pilih aliran</option>
        <option>Ringan</option>
        <option>Sedang</option>
        <option>Berat</option>
      </select>

      <label for="symptoms">Gejala:</label>
      <input type="text" id="symptoms" placeholder="Contoh: Kram, jerawat" />

      <label for="mood">Suasana Hati:</label>
      <input type="text" id="mood" placeholder="Contoh: Murung, senang" />

      <button type="submit" id="submitBtn">Simpan</button>
    </form>

    <h2>Riwayat Siklus</h2>
    <table id="cycleTable">
      <thead>
        <tr>
          <th>Mulai</th>
          <th>Selesai</th>
          <th>Aliran</th>
          <th>Gejala</th>
          <th>Mood</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <!-- Data akan muncul di sini -->
      </tbody>
    </table>
  </div>

  <a href="wawasan.html" class="wawasan-btn">Lihat Siklus</a>

  <script>
    const form = document.getElementById('cycleForm');
    const table = document.getElementById('cycleTable').querySelector('tbody');
    const submitBtn = document.getElementById('submitBtn');
    const formTitle = document.getElementById('formTitle');

    let data = [];

    const savedData = localStorage.getItem("cycleData");
    if (savedData) {
      data = JSON.parse(savedData);
      renderTable();
    }

    let editIndex = -1;

    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const entry = {
        start: document.getElementById('startDate').value,
        end: document.getElementById('endDate').value,
        flow: document.getElementById('flow').value,
        symptoms: document.getElementById('symptoms').value,
        mood: document.getElementById('mood').value
      };

      if(editIndex === -1) {
        data.push(entry);
      } else {
        data[editIndex] = entry;
        editIndex = -1;
        submitBtn.textContent = 'Simpan';
        formTitle.textContent = 'Tambah Catatan Baru';
      }

      form.reset();
      renderTable();
    });

    function renderTable() {
      table.innerHTML = '';
      data.forEach((entry, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
          <td>${entry.start}</td>
          <td>${entry.end}</td>
          <td>${entry.flow}</td>
          <td>${entry.symptoms}</td>
          <td>${entry.mood}</td>
          <td>
            <button class="btn-edit" onclick="editEntry(${index})">Edit</button>
            <button class="btn-delete" onclick="deleteEntry(${index})">Hapus</button>
          </td>
        `;
        table.appendChild(row);
      });

      localStorage.setItem("cycleData", JSON.stringify(data));
    }

    function editEntry(index) {
      const entry = data[index];
      document.getElementById('startDate').value = entry.start;
      document.getElementById('endDate').value = entry.end;
      document.getElementById('flow').value = entry.flow;
      document.getElementById('symptoms').value = entry.symptoms;
      document.getElementById('mood').value = entry.mood;

      editIndex = index;
      submitBtn.textContent = 'Update';
      formTitle.textContent = 'Edit Catatan';
    }

    function deleteEntry(index) {
      if(editIndex === index) {
        form.reset();
        submitBtn.textContent = 'Simpan';
        formTitle.textContent = 'Tambah Catatan Baru';
        editIndex = -1;
      }
      data.splice(index, 1);
      renderTable();
    }
  </script>
</body>
</html>
