<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css'])
</head>

<body>
    <section class="dropDownSection">
        <h1>CS MONITORING TOOL</h1>
        <h4>Convert your csv file into graphs <span class="highlightSpan">INSTANTLY!<span></h4>
        <div class="dropDownArea">
            <img class="dropDownImage" src="{{ asset('images/icons/document.png') }}" alt="">
            <h4>Drop Your Daily CS Score Here!!!</h4>
            <p>Accepts .csv file</p>
        </div>
    </section>
    <section class="graphsSection">
        <div>
            <h4>Good And Bad Samples</h4>
            <input class="samplesStartDateInput" type="date">
            <input class="samplesEndDateInput" type="date">
            <select class="sampleNetworkSelect">
                <option value="" disabled selected>Select Network</option>
                <option value="Globe">Globe</option>
                <option value="Smart">Smart</option>
                <option value="DITO">DITO</option>
            </select>
            <select class="sampleTechSelect">
                <option value="" disabled selected>Select Tech Type</option>
                <option value="lte">lte</option>
                <option value="5g">5g</option>
                <option value="cellular">cellular</option>
            </select>
        </div>
        <div class="sampleGraphContainer">
            <canvas class="sampleGraph"></canvas>
        </div>
    </section>
    <section class="consistencyGraphs">
        <div class="consistencyGraphContainer">
            <canvas class="consistencyGraph"></canvas>
        </div>
        <div>
            <h4>Consistency Scores</h4>
            <input class="consistencyStartDateInput" type="date">
            <input class="consistencyEndDateInput" type="date">
            <select class="consistencyNetworkSelect">
                <option value="" disabled selected>Select Network</option>
                <option value="Globe">Globe</option>
                <option value="Smart">Smart</option>
                <option value="DITO">DITO</option>
            </select>
            <select class="consistencyTechSelect">
                <option value="" disabled selected>Select Tech Type</option>
                <option value="lte">lte</option>
                <option value="5g">5g</option>
                <option value="cellular">cellular</option>
            </select>
        </div>
    </section>
</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    rows = []
    const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    function dropAreaInit() {
        const dropArea = document.querySelector(".dropDownArea");

        const active = () => dropArea.classList.add("dragOver")

        const inactive = () => dropArea.classList.remove("dragOver")

        const prevents = (e) => e.preventDefault();

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach((eventName) => {
            dropArea.addEventListener(eventName, prevents)
        });

        ['dragenter', 'dragover'].forEach((eventName) => {
            dropArea.addEventListener(eventName, active)
        });

        ['dragleave', 'drop'].forEach((eventName) => {
            dropArea.addEventListener(eventName, inactive)
        });

        dropArea.addEventListener('drop', handleDrop)
    }

    document.addEventListener("DOMContentLoaded", dropAreaInit)


    const handleDrop = async (e) => {
        const dt = e.dataTransfer
        const files = dt.files
        const file = await files[0]
        const rawText = await file.text()
        const unFilteredRows = rawText
            .trim()
            .split(/\r?\n/)
            .filter((line) => line.trim() !== "")
            .map(parseCSVLine);

        unFilteredRows.shift();

        unFilteredRows.filter((row) => row[9] !== "").forEach((row) => {
            const goodSample = (row[4] * row[9]) / 100;
            const badSample = row[4] - goodSample;

            const rowData = {
                provider: row[0],
                aggregate_date: row[2],
                sample_count: row[4],
                technology: row[6],
                consistency: row[9],
                good_sample: goodSample,
                bad_sample: badSample,
            }
            rows.push(rowData)
        })
    }

    function parseCSVLine(line) {
        const result = [];
        let current = "";
        let inQuotes = false;

        for (let i = 0; i < line.length; i++) {
            const char = line[i];

            if (char === '"') {
                if (inQuotes && line[i + 1] === '"') {
                    current += '"';
                    i++;
                } else {
                    inQuotes = !inQuotes; // Toggle inside/outside quotes
                }
            } else if (char === "," && !inQuotes) {
                result.push(current.trim());
                current = "";
            } else {
                current += char;
            }
        }

        result.push(current.trim());
        return result;
    }

    window.formatDate = function(dateString) {
        if (!dateString) return ''; // Handle cleared input
        const [year, month, day] = dateString.split('-');
        const monthName = MONTHS[parseInt(month, 10) - 1];
        
        return `${monthName} ${parseInt(day, 10)}, ${year}`;
    }

    window.getMonthShortName = function(monthNumber) {
        const date = new Date(2000, monthNumber - 1, 1);
        return date.toLocaleString('en-US', { month: 'short' });
    }

    window.groupByAggregateDateAsArray = function(items) {
        const map = new Map();

        for (const item of items) {
            const key = item.aggregate_date;
            if (!map.has(key)) {
                map.set(key, {
                    aggregate_date: key,
                    items: []
                });
            }
            map.get(key).items.push(item);
        }

        return Array.from(map.values());
    }

</script>
@vite(['resources/js/badAndGoodSample.js'])
@vite(['resources/js/consistency.js'])

</html>
