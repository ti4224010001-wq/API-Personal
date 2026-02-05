<?php
$animeBusqueda = "jujutsu kaisen 0";
$url = "https://api.jikan.moe/v4/anime?q=" . urlencode($animeBusqueda) . "&limit=1";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'); 
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$info = $data['data'][0] ?? null;

if (!$info) {
    die("Error: Anime no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Anime</title> <style>
        body {   
            background: linear-gradient(135deg, #0061ff 0%, #60efff 100%);
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        
        .card {
            background-color: white;
            width: 340px; 
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px); 
        }

        
        .poster {
            width: 100%;
            height: auto; 
            display: block; 
        }

        .contenido {
            padding: 20px 25px;
        }

        h2 {
            margin: 0 0 10px 0;
            font-size: 1.5rem;
            color: #222;
        }

        .badge {
            background-color: #0061ff;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0 0 20px 0;
            font-size: 0.95rem;
        }

        li {
            padding: 5px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
        }

        .btn {
            display: block;
            width: 100%;
            text-align: center;
            background-color: #222;
            color: white;
            padding: 12px 0;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn:hover {
            background-color: #000;
        }
    </style>
</head>
<body>

    <div class="card">
        <img src="<?php echo $info['images']['jpg']['large_image_url']; ?>" alt="Poster" class="poster">
        
        <div class="contenido">
            <h2><?php echo $info['title']; ?></h2>
            
            <span class="badge"><?php echo $info['status']; ?></span>

            <ul>
                <li><span>Episodios:</span> <strong><?php echo $info['episodes'] ?? 'N/A'; ?></strong></li>
                <li><span>Puntuación:</span> <strong>★ <?php echo $info['score']; ?></strong></li>
                <li><span>Año:</span> <strong><?php echo $info['year'] ?? '-'; ?></strong></li>
                <li><span>Tipo:</span> <strong><?php echo $info['type']; ?></strong></li>
            </ul>

            <a href="<?php echo $info['url']; ?>" target="_blank" class="btn">Ver Detalles</a>
        </div>
    </div>

</body>
</html>