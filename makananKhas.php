<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['status'] != 'login') {
    header("Location: login.php?error=login_dulu");
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Makanan Khas</title> 
    <link rel="stylesheet" href="style.css"/> 
    </head>
<body>
    <header>
        <span>Makanan Khas</span>
        <span class="greeting">Hi, <?php echo htmlspecialchars($username); ?></span>
    </header>

    <header>Makanan Khas</header>

    <div class="container">
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="makananKhas.php">Makanan Khas</a></li>
                    <li><a href="tabel_wisata.html">Objek Wisata</a></li>
                    <li><a href="logout.php">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <section class="content">
            
            <h1>Daftar Makanan Khas Sulawesi Selatan</h1>
            
            <form id="food-form">
            <h2>Tambah Makanan Khas</h2>
                
                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label for="food-name">Nama Makanan:</label>
                        <input type="text" id="food-name" name="food-name" placeholder="Masukkan nama makanan...">
                    </div>
                    <div style="flex: 1;">
                        <label for="food-desc">Deskripsi Makanan:</label>
                        <input type="text" id="food-desc" name="food-desc" placeholder="Masukkan deskripsi makanan...">
                    </div>
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="food-image">Gambar Makanan:</label>
                    <input type="file" id="food-image" name="food-image" accept="image/*">
                </div>
                <div class="add-button">
                    <button type="submit" id="submit-btn">Tambah</button> 
                </div>
            </form>

            <table id="food-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Makanan</th>
                        <th>Gambar</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Coto Makassar</td>
                        <td>
                            <img src="assets/coto.jpg" alt="Coto Makassar" width="100"/>
                        </td>
                        <td>
                            Hidangan sup tradisional khas Makassar, terbuat dari daging sapi
                            dan rempah khas.
                        </td>
                        <td>
                            <button class="edit-btn" onclick="editRow(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Pallubasa</td>
                        <td>
                            <img src="assets/palbas.jpg" alt="Pallubasa" width="100" />
                        </td>
                        <td>
                            Makanan khas Makassar, mirip dengan Coto Makassar namun dengan
                            tambahan kelapa parut.
                        </td>
                        <td>
                            <button class="edit-btn" onclick="editRow(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Pisang Ijo</td>
                        <td>
                            <img src="assets/pisjo.jpg" alt="Pisang Ijo" width="100" />
                        </td>
                        <td>
                            Hidangan penutup berbahan dasar pisang yang dibalut dengan
                            adonan tepung berwarna hijau.
                        </td>
                        <td>
                            <button class="edit-btn" onclick="editRow(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        let editingRow = null;

        const foodForm = document.getElementById('food-form');
        const foodTable = document.getElementById('food-table').getElementsByTagName('tbody')[0];
        const submitBtn = document.getElementById('submit-btn');

        foodForm.addEventListener('submit', function(e){
            e.preventDefault();

            const foodName = document.getElementById('food-name').value;
            const foodDesc = document.getElementById('food-desc').value;
            const foodImageFile = document.getElementById('food-image').files[0];

            if (foodName && foodDesc && foodImageFile) {
                
                if(editingRow){
                    const cellName = editingRow.cells[1];
                    const cellImage = editingRow.cells[2];
                    const cellDesc = editingRow.cells[3];

                    cellName.textContent = foodName;
                    cellDesc.textContent = foodDesc;

                    const reader = new FileReader();
                    reader.onload = function(e){
                        cellImage.innerHTML = `<img src="${e.target.result}" alt="${foodName}" width="100">`;
                    };
                    reader.readAsDataURL(foodImageFile);
                    editingRow = null;
                    submitBtn.textContent = 'Tambah';

                } else {
                    const newRow = foodTable.insertRow();

                    const cellNo = newRow.insertCell(0);
                    const cellName = newRow.insertCell(1);
                    const cellImage = newRow.insertCell(2);
                    const cellDesc = newRow.insertCell(3);
                    const cellAction = newRow.insertCell(4);

                    cellNo.textContent = foodTable.rows.length;
                    cellName.textContent = foodName;

                    const reader = new FileReader();
                    reader.onload = function(e){
                        cellImage.innerHTML = `<img src="${e.target.result}" alt="${foodName}" width="100">`;
                    };
                    reader.readAsDataURL(foodImageFile);

                    cellDesc.textContent = foodDesc;
                    cellAction.innerHTML = `
                        <button class="edit-btn" onclick="editRow(this)">Edit</button>
                        <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                    `;
                }
                foodForm.reset();

            } else {
                alert('Nama, Deskripsi, dan Gambar harus diisi.');
            }
        });

        function deleteRow(button){
            const konfirmasi = confirm("Apakah Anda yakin ingin menghapus data ini?");
            
            if (konfirmasi) {
                const row = button.parentElement.parentElement;
                row.parentElement.removeChild(row);

                const rows = document.getElementById('food-table').getElementsByTagName('tbody')[0].rows;
                for(let i=0; i<rows.length; i++){
                    rows[i].cells[0].textContent = i + 1;
                }
            }
        }
        function editRow(button) {
            const row = button.parentElement.parentElement;
            editingRow = row;

            const foodName = row.cells[1].textContent;
            const foodDesc = row.cells[3].textContent;
            document.getElementById('food-name').value = foodName;
            document.getElementById('food-desc').value = foodDesc;
            submitBtn.textContent = 'Simpan';
        }
    </script>
</body>
</html>