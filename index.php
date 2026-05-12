<?php

include 'data/vehicles.php';

$filteredVehicles = $vehicles;

// Get Selected Values
$selectedMaker = $_GET['maker'] ?? '';
$selectedModel = $_GET['model'] ?? '';
$selectedYear  = $_GET['year'] ?? '';

// Filter by Maker
if ($selectedMaker != '') {

    $filteredVehicles = array_filter($filteredVehicles, function ($vehicle) use ($selectedMaker) {
        return $vehicle['maker'] == $selectedMaker;
    });
}

// Filter by Model
if ($selectedModel != '') {

    $filteredVehicles = array_filter($filteredVehicles, function ($vehicle) use ($selectedModel) {
        return $vehicle['model'] == $selectedModel;
    });
}

// Filter by Year
if ($selectedYear != '') {

    $filteredVehicles = array_filter($filteredVehicles, function ($vehicle) use ($selectedYear) {
        return $vehicle['year'] == $selectedYear;
    });
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vehicle Search</title>

    <link rel="stylesheet" href="./assets/style.css">

</head>

<body>

<div class="container">

    <h1>Vehicle Search</h1>

    <form method="GET">

        <!-- MAKER -->
        <select id="maker" name="maker">

            <option value="">Select Maker</option>

            <option value="Toyota" <?php if($selectedMaker == 'Toyota') echo 'selected'; ?>>
                Toyota
            </option>

            <option value="Honda" <?php if($selectedMaker == 'Honda') echo 'selected'; ?>>
                Honda
            </option>

            <option value="Suzuki" <?php if($selectedMaker == 'Suzuki') echo 'selected'; ?>>
                Suzuki
            </option>

        </select>

        <!-- MODEL -->
        <select id="model" name="model">

            <option value="">Select Model</option>

        </select>

        <!-- YEAR -->
        <select name="year" id="year">

            <option value="">Select Year</option>

            <option value="2019" <?php if($selectedYear == '2019') echo 'selected'; ?>>
                2019
            </option>

            <option value="2020" <?php if($selectedYear == '2020') echo 'selected'; ?>>
                2020
            </option>

            <option value="2021" <?php if($selectedYear == '2021') echo 'selected'; ?>>
                2021
            </option>

            <option value="2022" <?php if($selectedYear == '2022') echo 'selected'; ?>>
                2022
            </option>

        </select>

        <button type="submit">
            Search Vehicles
        </button>

    </form>

    <!-- RESULTS -->
    <div class="results">

        <?php if(count($filteredVehicles) > 0): ?>

            <?php foreach($filteredVehicles as $vehicle): ?>

                <div class="card">

                    <h3><?php echo $vehicle['maker']; ?></h3>

                    <p>Model: <?php echo $vehicle['model']; ?></p>

                    <p>Year: <?php echo $vehicle['year']; ?></p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty-state">
                No vehicles found
            </div>

        <?php endif; ?>

    </div>

</div>

<script>

const vehicles = <?php echo json_encode($vehicles); ?>;

const makerSelect = document.getElementById('maker');
const modelSelect = document.getElementById('model');

const selectedModel = "<?php echo $selectedModel; ?>";

// Load Models
function loadModels(maker, selected = '') {

    modelSelect.innerHTML = '<option value="">Select Model</option>';

    const filtered = vehicles.filter(vehicle => vehicle.maker === maker);

    const models = [...new Set(filtered.map(vehicle => vehicle.model))];

    models.forEach(model => {

        const option = document.createElement('option');

        option.value = model;
        option.textContent = model;

        // Keep selected after search
        if(model === selected){
            option.selected = true;
        }

        modelSelect.appendChild(option);

    });
}

// On Page Load
if(makerSelect.value !== ''){
    loadModels(makerSelect.value, selectedModel);
}

// On Maker Change
makerSelect.addEventListener('change', function(){

    loadModels(this.value);

});

</script>

</body>
</html>