<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Input Nilai</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #f0f4f8;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .form-card {
      background: #ffffff;
      padding: 28px 32px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 380px;
    }

    .form-card h2 {
      margin-top: 0;
      margin-bottom: 20px;
      text-align: center;
      color: #1e293b;
    }

    .form-group {
      margin-bottom: 16px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #334155;
      font-size: 14px;
    }

    input[type="text"],
    input[type="password"],
    input[type="number"],
    select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      font-size: 14px;
      outline: none;
      transition: border-color 0.2s;
    }

    input:focus,
    select:focus {
      border-color: #2563eb;
    }

    button {
      width: 100%;
      padding: 11px;
      background-color: #2563eb;
      color: #ffffff;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    button:hover {
      background-color: #1d4ed8;
    }
  </style>
</head>
<body>

  <div class="form-card">
    <h2>Form Input Nilai</h2>
    <form action="" method="POST">
      <!-- Username -->
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Masukkan username" required>
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
      </div>

      <!-- Mata Kuliah -->
      <div class="form-group">
        <label for="matkul">Mata Kuliah</label>
        <select id="matkul" name="matkul" required>
          <option value="" disabled selected>-- Pilih Mata Kuliah --</option>
          <option value="DM">DM</option>
          <option value="PPL">PPL</option>
        </select>
      </div>

      <!-- Nilai -->
      <div class="form-group">
        <label for="nilai">Nilai</label>
        <input type="number" id="nilai" name="nilai" placeholder="0 - 100" min="0" max="100" required>
      </div>

      <button type="submit">Kirim</button>
    </form>
  </div>

</body>
</html>
