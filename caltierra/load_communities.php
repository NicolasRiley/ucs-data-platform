<?php
    // SET YOUR VARIABLES HERE
    $db_host = "localhost";
    $db_name = "ucs";
    $db_password = "";
    $table_name = "all_comms_i16";
    $geojson = "geojson";

    $db = new PDO("pgsql:host={$db_host};port=5432;dbname={$db_name};", "postgres", "{$db_password}");
    $sql = $db->query("SELECT ST_AsGeoJSON(ST_Transform(geom, 4326), 5) as {$geojson} FROM {$table_name}");

    $features = [];

    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
        // Takes a JSON encoded string and converts it into a PHP value
        $geometry = json_decode($row[$geojson], true);

        // Drop geometry column and keep remaining columns as feature properties
        // (this will be relevant if we selected more columns than just geometry...)
        unset($row[$geojson]);
        $features[] = [
            'type' => 'Feature',
            'geometry' => $geometry,
            'properties' => $row
        ];
    }

    // Wrap all features into a standard GeoJSON FeatureCollection
    $featureCollection = [
        'type' => 'FeatureCollection',
        'features' => $features
    ];

    echo json_encode($featureCollection);

?>