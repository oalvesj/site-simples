<?php
// Carrega projetos existentes
$data = json_decode(file_get_contents('projetos.json'), true) ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Portfolio Simples</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #007bff;
        }
        form {
            background: white;
            padding: 20px;
            max-width: 500px;
            margin: 20px auto 40px auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        form input[type="text"], form textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            box-sizing: border-box;
            resize: vertical;
        }
        form button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        form button:hover {
            background-color: #0056b3;
        }
        .projects {
            max-width: 800px;
            margin: 0 auto;
        }
        .project {
            background: white;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 1px 5px rgba(0,0,0,0.1);
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .project img {
            max-width: 120px;
            max-height: 80px;
            border-radius: 5px;
            object-fit: cover;
        }
        .project-info {
            flex: 1;
        }
        .project-info h2 {
            margin: 0 0 8px 0;
            color: #007bff;
            font-size: 1.2rem;
        }
        .project-info p {
            margin: 0;
            color: #555;
        }
        @media (max-width: 600px) {
            .project {
                flex-direction: column;
                align-items: flex-start;
            }
            .project img {
                max-width: 100%;
                max-height: none;
            }
        }
    </style>
</head>
<body>

<h1>My Portfolio</h1>

<form method="post" action="add_project.php">
    <input type="text" name="title" placeholder="Project Title" required />
    <textarea name="desc" placeholder="Project Description" required></textarea>
    <input type="text" name="img" placeholder="Image URL (optional)" />
    <button type="submit">Add Project</button>
</form>

<div class="projects">
    <?php foreach ($data as $project): ?>
        <div class="project">
            <?php if (!empty($project['img'])): ?>
                <img src="<?= htmlspecialchars($project['img']) ?>" alt="<?= htmlspecialchars($project['title']) ?>" />
            <?php endif; ?>
            <div class="project-info">
                <h2><?= htmlspecialchars($project['title']) ?></h2>
                <p><?= nl2br(htmlspecialchars($project['desc'])) ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
