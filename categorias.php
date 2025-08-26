<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Categorías</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        /* General */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafc;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h1 {
            text-align: center;
            margin: 20px 0;
            font-size: 24px;
            color: #333;
        }

        .navbar {
        width: 100%;
        max-width: 1200px;
        background-color: #000; /* Negro */
        display: flex;
        transform: translate(5%, 10%);
        justify-content: space-around;
        align-items: center;
        padding: 10px 0;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    }

    .navbar a {
        color: #FFC107; /* Amarillo */
        text-decoration: none;
        font-size: 16px;
        padding: 8px 15px;
        border-radius: 5px;
        transition: all 0.3s;
    }

    .navbar a:hover {
        background-color: #FFC107; /* Fondo amarillo */
        color: #000; /* Texto negro */
    }

        table {
            width: 50%;
            transform: translate(50%, 0);
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }

        thead {
            background-color: #FFC107;
            color: black;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
            transition: background-color 0.3s ease;
        }

        /* Buttons */
        .register-btn {
            display: block;
            margin: 20px auto;
            background-color:  #FFC107;
            color: #000;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .register-btn:hover {
            background-color: #000;
            color: #FFC107;
            transform: translateY(-3px);
        }

        .edit-btn, .delete-btn {
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background-color: #28a745;
        }

        .edit-btn:hover {
            background-color: #218838;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
            z-index: 10;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }

        .modal-footer button {
            padding: 10px 15px;
            font-size: 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .save-btn {
            background-color: #007bff;
            color: white;
        }

        .cancel-btn {
            background-color: #dc3545;
            color: white;
        }

        .save-btn:hover {
            background-color: #0056b3;
        }

        .cancel-btn:hover {
            background-color: #c82333;
        }

        @media (max-width: 600px) {
            .navbar {
                flex-wrap: wrap;
            }

            table {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<nav class="navbar">
    <a href="./inventario.php"><i class="bx bx-archive"></i>Inventario</a>
</nav>

<h1>Gestión de Categorías</h1>
    <button onclick="openModal()" class="register-btn">Agregar Categoría</button>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Conexión a la base de datos
                $servername = "localhost"; 
                $username = "root";        
                $password = "";            
                $dbname = "inventario";    

                $conn = new mysqli($servername, $username, $password, $dbname);

                if ($conn->connect_error) {
                    die("Error de conexión: " . $conn->connect_error);
                }

                $sql = "SELECT id, nombre FROM categorias";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['nombre']}</td>
                                <td class='action-buttons'>
                                    <button class='edit-btn' onclick='openModal({$row['id']})'>
                                        <i class='bx bx-edit-alt'></i>
                                    </button>
                                    <button class='delete-btn' onclick='deleteCategory({$row['id']})'>
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No hay categorías disponibles</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div id="categoryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">Agregar / Editar Categoría</div>
            <form id="categoryForm">
                <div class="form-group">
                    <label for="categoryName">Nombre</label>
                    <input type="text" id="categoryName" name="categoryName" placeholder="Nombre de la Categoría" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="save-btn" onclick="saveCategory()">Guardar</button>
                    <button type="button" class="cancel-btn" onclick="closeModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    let categories = []; // Almacenar categorías desde la base de datos
    let editMode = false; // Controlar si es modo edición
    let currentEditId = null; // Almacenar el ID de la categoría en edición

    // Obtener las categorías desde la base de datos
    async function fetchCategories() {
        try {
            const response = await fetch('./funciones/obtener_cate.php');
            if (!response.ok) throw new Error('Error al obtener los datos');
            const data = await response.json();
            categories = data;
            renderTable(); // Renderizar tabla con categorías
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Llamar a fetchCategories cuando la página cargue
    document.addEventListener('DOMContentLoaded', fetchCategories);

    // Abrir el modal para agregar o editar
    function openModal(id = null) {
        document.getElementById('categoryModal').style.display = 'flex';
        document.getElementById('categoryForm').reset();
        editMode = id !== null; // Si id es null, es agregar
        currentEditId = id;

        if (editMode) {
            const category = categories.find(cat => cat.id === id);
            document.getElementById('categoryName').value = category.nombre; // Cargar nombre de la categoría
        }
    }

    // Cerrar el modal
    function closeModal() {
        document.getElementById('categoryModal').style.display = 'none';
    }

    // Guardar o actualizar categoría
    async function saveCategory() {
        const name = document.getElementById('categoryName').value.trim();

        if (!name) {
            alert('El nombre de la categoría no puede estar vacío');
            return;
        }

        const formData = new FormData();
        formData.append('categoryName', name);

        if (editMode) {
            // Si estamos en modo edición, incluimos el ID de la categoría
            formData.append('categoryId', currentEditId);
        }

        try {
            const url = editMode ? './funciones/editar_categoria.php' : './funciones/agregar_categoria.php';
            const response = await fetch(url, {
                method: 'POST',
                body: formData,
            });

            const data = await response.json();

            if (data.status === 'success') {
                alert(data.message);
                fetchCategories();  // Recargar las categorías
                closeModal();       // Cerrar el modal
            } else {
                alert(data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Recargue');
        }
    }

    // Función para renderizar la tabla de categorías
    function renderTable() {
        const tableBody = document.querySelector('table tbody');
        tableBody.innerHTML = ''; // Limpiar la tabla antes de renderizar

        if (categories.length > 0) {
            categories.forEach(category => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${category.id}</td>
                    <td>${category.nombre}</td>
                    <td class='action-buttons'>
                        <button class='edit-btn' onclick='openModal(${category.id})'>
                            <i class='bx bx-edit-alt'></i>
                        </button>
                        <button class='delete-btn' onclick='deleteCategory(${category.id})'>
                            <i class='bx bx-trash'></i>
                        </button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        } else {
            tableBody.innerHTML = '<tr><td colspan="3">No hay categorías disponibles</td></tr>';
        }
    }

    // Eliminar categoría
    async function deleteCategory(id) {
        if (confirm(`¿Estás seguro de eliminar la categoría? verifique si un producto no contenga esta categoria`)) {
            const formData = new FormData();
            formData.append('categoryId', id);

            try {
                const response = await fetch('./funciones/eliminar_categoria.php', {
                    method: 'POST',
                    body: formData,
                });

                const data = await response.json();

                if (data.status === 'success') {
                    alert(data.message);
                    fetchCategories();  // Recargar las categorías
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Hubo un error al eliminar la categoría');
            }
        }
    }

    </script>

</body>
</html>