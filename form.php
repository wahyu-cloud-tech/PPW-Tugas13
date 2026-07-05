<?php
include 'header.php';
?>

<div class="container">
    <h2>Form Data Mahasiswa</h2>

    <Form action="hasil.php" method="POST">

        <label>Nama:</label>
        <input type="text" name="nama" required>
        
        <label>NIM:</label>
        <input type="text" name="nim" required>

        <label>Program Studi:</label>
        <input type="text" name="prodi" required>

        <label>Semester:</label>
        <select name="semester" required>
            <option value="">Pilih Semester</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
        </select>

        <label>Email</label>
        <input type="email" name="email" required>
        
        <button type="submit">
        Submit
        </button>

    </Form>

    </div>

<?php
include 'footer.php';
?>