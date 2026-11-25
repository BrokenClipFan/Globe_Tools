const conStartDateInput = document.querySelector('.consistencyStartDateInput')
const conEndDateInput = document.querySelector('.consistencyEndDateInput')
const conNetworkSelect = document.querySelector('.consistencyNetworkSelect')
const conTechSelect = document.querySelector('.consistencyTechSelect')
let consistencyGraphs

conStartDateInput.addEventListener('change', updateGraph)
conEndDateInput.addEventListener('change', updateGraph)
conNetworkSelect.addEventListener('change', updateGraph)
conTechSelect.addEventListener('change', updateGraph)

function updateGraph() {
    const startDate = conStartDateInput.value
    const endDate = conEndDateInput.value
    const network = conNetworkSelect.value
    const tech = conTechSelect.value

    if(!startDate || !endDate || !network || !tech)
        return

    const filteredStartDate = formatDate(startDate);    
    const filteredEndDate = formatDate(endDate); 
    
    filterConsistency(filteredStartDate, filteredEndDate, network, tech)
}

function filterConsistency(startDate, endDate, network, tech) {
    const groupedByDate = groupByAggregateDateAsArray(rows);

    const start = groupedByDate.findIndex((el) => el.aggregate_date == startDate)
    const end = groupedByDate.findIndex((el) => el.aggregate_date == endDate)
    
    const sliceDates = groupedByDate.slice(start, end + 1)

    const filteredData = sliceDates.map((el) => {
        return {
            aggregate_date: el.aggregate_date,
            items: el.items
                .filter(item =>
                    item.technology.toLowerCase() === tech.toLowerCase()
                )
                .map(item => ({
                    provider: item.provider,
                    technology: item.technology,
                    consistency: item.consistency
                }))
        };
    });

    const dates = filteredData.map((el) => el.aggregate_date)
    const values = filteredData.map((el) => {return el.items.map((item) => item.consistency)})
    console.log(values)
}

function renderConsistencyGraphs(labels, goodSamples, badSamples) {
    const ctx = document.querySelector(".consistencyGraph");

    if(consistencyGraphs) {
        consistencyGraphs.destroy() 
    }

    consistencyGraphs = new Chart(ctx, {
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