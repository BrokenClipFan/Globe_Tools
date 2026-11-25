const samplesStartDateInput = document.querySelector('.samplesStartDateInput')
const samplesEndDateInput = document.querySelector('.samplesEndDateInput')
const sampleTechSelect = document.querySelector('.sampleTechSelect')
const sampleNetworkSelect = document.querySelector('.sampleNetworkSelect')
const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
let sampleGraph

    samplesStartDateInput.addEventListener('change', (event) => {
        updateSampleGraph()
    });

    samplesEndDateInput.addEventListener('change', (event) => {
        updateSampleGraph()
    });

    sampleTechSelect.addEventListener('change', (event) => {
        updateSampleGraph()
    });

    sampleNetworkSelect.addEventListener('change', (event) => {
        updateSampleGraph()
    });

    function formatDate(dateString) {
    if (!dateString) return ''; // Handle cleared input
        const [year, month, day] = dateString.split('-');
        const monthName = MONTHS[parseInt(month, 10) - 1];
        
        return `${monthName} ${parseInt(day, 10)}, ${year}`;
    }

    function getMonthShortName(monthNumber) {
        const date = new Date(2000, monthNumber - 1, 1);
        return date.toLocaleString('en-US', { month: 'short' });
    }

    function updateSampleGraph() {
        const startDate = formatDate(samplesStartDateInput.value);    
        const endDate = formatDate(samplesEndDateInput.value);    
        const network = sampleNetworkSelect.value
        const tech = sampleTechSelect.value

        if(!startDate || !endDate || !network || !tech)
            return

        calcGoodAndBad(startDate, endDate, network, tech)
    }

    function calcGoodAndBad(startDate, endDate, network, tech) {
        const provider = network.toLowerCase();
        const technology = tech.toLowerCase();

        const groupedByDate = groupByAggregateDateAsArray(rows);

        const indexOfStartDate = groupedByDate.findIndex((el) => el.aggregate_date == startDate)
        const indexOfEndDate = groupedByDate.findIndex((el) => el.aggregate_date == endDate)
        const slicedDates = groupedByDate.slice(indexOfStartDate, indexOfEndDate + 1)

        const filteredData = slicedDates.map((el) => {
            const samples = el.items.filter((item) =>
                item.provider.toLowerCase() === provider &&
                item.technology.toLowerCase() === technology
            );

            return {
                date: el.aggregate_date,
                good: samples.reduce((sum, item) => sum + Number(item.good_sample), 0),
                bad: samples.reduce((sum, item) => sum + Number(item.bad_sample), 0)
            };
        });

        const dates = filteredData.map(el => el.date);
        
        const goodSamples = filteredData.map(el => el.good);
        const badSamples = filteredData.map(el => el.bad);

        renderSampleGraphs(dates, goodSamples, badSamples);
    }

    function renderSampleGraphs(labels, goodSamples, badSamples) {
        const ctx = document.querySelector(".sampleGraph");

        if(sampleGraph) {
           sampleGraph.destroy() 
        }

        sampleGraph = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Bad Samples',
                        data: badSamples,
                        borderwidth: 1,
                        yAxisID: "y",
                    },
                    {
                        type: 'line',
                        label: 'Good Samples',
                        data: goodSamples,
                        tension: 0.2,
                        yAxisID: "y1",
                    }
                ],
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        })
    }

    function groupByAggregateDateAsArray(items) {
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