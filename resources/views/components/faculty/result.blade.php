@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js">


<div class="container-fluid py-4">
<div class="d-flex justify-content-end">
    <button onclick="printPage()" class="btn btn-md btn-rounded btn-outline-danger" style="margin-bottom: 10px; margin-right: 15px;">Print / PDF</button>
</div>
    <div class="col-12 printcontent" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">

            <div class="logo" style="display: flex; align-items: center;">
                <!-- Logo on the left side -->
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 100px; height: auto; margin-right: 200px; margin-left: 50px;">
            
                <div class="title_report">
                        <h5>Summary Report</h5>
                        <p>Student’s Assessment of Faculty Teaching Performance</p>
                        @foreach($details as $detail)
                            <p>{{ $detail->semester }} Semester - {{ $detail->school_year }}</p>
                        @endforeach
                        <p>{{ $program }}</p>
                </div>
            </div>
            <hr>

            <div class="card_header">
                <div class="detail-item">
                    <h6>Name:</h6>
                    <span>{{ $name->faculty }}</span>
                </div>
                <div class="detail-item">
                    <h6>Subject:</h6>
                    <span>{{ $subjectName }}</span>
                </div>
            </div>
            <hr>

            <div class="card-body px-5 pt-0 pb-3">
                <table class="table mean_table" style="margin-top: 20px;">
                    <thead>
                        <tr class="table-secondary">
                            <th class="text-center" scope="col">Score</th>
                            <th class="text-center" scope="col">Mean Ranges</th>
                            <th class="text-center" scope="col">Description</th>
                            <th class="text-center" scope="col">Interpretation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">5</td>
                            <td class="text-center">4.21 - 5.00</td>
                            <td class="text-center">Excellent</td>
                            <td class="text-left">The teacher always exhibits the quality being rated.</td>
                        </tr>
                        <tr>
                            <td class="text-center">4</td>
                            <td class="text-center">3.41 - 4.20</td>
                            <td class="text-center">Very Good</td>
                            <td class="text-left">The teacher most of the time exhibits the quality being rated.</td>
                        </tr>
                        <tr>
                            <td class="text-center">3</td>
                            <td class="text-center">2.61 - 3.40</td>
                            <td class="text-center">Good</td>
                            <td class="text-left">The teacher sometimes exhibits the quality being rated.</td>
                        </tr>
                        <tr>
                            <td class="text-center">2</td>
                            <td class="text-center">1.81 - 2.60</td>
                            <td class="text-center">Fair</td>
                            <td class="text-left">The teacher seldom exhibits the quality being rated.</td>
                        </tr>
                        <tr>
                            <td class="text-center">1</td>
                            <td class="text-center">1.00 - 1.80</td>
                            <td class="text-center">Poor</td>
                            <td class="text-left">The teacher sometimes exhibits the quality being rated.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-body px-0 pt-0 pb-2">
                <table class="table table-bordered tabulation_table" style="margin-top: 20px;">
                    <thead>
                        <tr class="table-secondary">
                            <th class="text-center" scope="col">No.</th>
                            <th class="text-center" scope="col"></th>
                            <th class="text-center" scope="col">Questions</th>
                            <th class="text-center" scope="col">Mean</th>
                            <th class="text-center" scope="col">Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $currentCriteria = null;
                        @endphp
                        @foreach ($mean as $index => $result)
                            @if ($currentCriteria !== $result->criteria)
                                <!-- Display criteria row -->
                                <tr>
                                    <td class="table-info"></td>
                                    <td class="table-info criteria" colspan="4" style="font-weight: bold;">{{ $result->criteria }}</td>
                                </tr>
                                @php
                                $currentCriteria = $result->criteria;
                                @endphp
                            @endif
                            <!-- Display question row -->
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-left"></td>
                                <td class="text-left question">{{ $result->question }}</td>
                                <td class="text-center">{{ number_format($result->Mean, 2) }}</td>
                                <td class="text-center">
                                    @if ($result->Mean >= 4.21 && $result->Mean <= 5.00)
                                        Excellent
                                    @elseif ($result->Mean >= 3.41 && $result->Mean <= 4.20)
                                        Very Good
                                    @elseif ($result->Mean >= 2.61 && $result->Mean <= 3.40)
                                        Good
                                    @elseif ($result->Mean >= 1.81 && $result->Mean <= 2.60)
                                        Fair
                                    @elseif ($result->Mean >= 1.00 && $result->Mean <= 1.80)
                                        Poor
                                    @else
                                        Invalid Range
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <!-- Display general average row -->
                        <tr>
                            <td colspan="2" style="font-weight: bold; color: red;">General Average:</td>
                            <td class="text-center"></td>
                            <td class="text-center" style="font-weight: bold; color: green;">
                                {{ number_format($overallMean, 2) }}
                            </td>
                            <td class="text-center" style="font-weight: bold; color: green;" title="Verbal Description">
                                @if ($overallMean >= 4.21 && $overallMean <= 5.00)
                                    Excellent
                                @elseif ($overallMean >= 3.41 && $overallMean <= 4.20)
                                    Very Good
                                @elseif ($overallMean >= 2.61 && $overallMean <= 3.40)
                                    Good
                                @elseif ($overallMean >= 1.81 && $overallMean <= 2.60)
                                    Fair
                                @elseif ($overallMean >= 1.00 && $overallMean <= 1.80)
                                    Poor
                                @else
                                    Invalid Range
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="box">
                    <div class="table card-body px-0 pt-0 pb-2">
                        <div class="card-header" style="margin-bottom: 38px;">
                            <h6>Mean Per Category</h6>
                        </div>
                        <div class="mean-table">
                            <table class="table table-bordered criteria_table" style="margin-top: 20px;">
                                <thead>
                                    <tr class="table-secondary">
                                        <th class="text-center" scope="col">Criteria</th>
                                        <th class="text-center" scope="col">Mean</th>
                                        <th class="text-center" scope="col">Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $currentCriteria = null;
                                    @endphp

                                    @foreach ($mean as $index => $result)
                                        <!-- Display criteria row -->
                                        @if ($currentCriteria !== $result->criteria)
                                            <tr>
                                                <td class="table-info" style="font-weight: bold;">{{ $result->criteria }}</td>
                                                <td class="text-center" style="font-weight: bold;">
                                                    {{ number_format($criteriaMean[$result->criteria], 2) }}
                                                </td>
                                                <td class="text-center" style="font-weight: bold;">
                                                    @if ($criteriaMean[$result->criteria] >= 4.21 && $criteriaMean[$result->criteria] <= 5.00)
                                                        Excellent
                                                    @elseif ($criteriaMean[$result->criteria] >= 3.41 && $criteriaMean[$result->criteria] <= 4.20)
                                                        Very Good
                                                    @elseif ($criteriaMean[$result->criteria] >= 2.61 && $criteriaMean[$result->criteria] <= 3.40)
                                                        Good
                                                    @elseif ($criteriaMean[$result->criteria] >= 1.81 && $criteriaMean[$result->criteria] <= 2.60)
                                                        Fair
                                                    @elseif ($criteriaMean[$result->criteria] >= 1.00 && $criteriaMean[$result->criteria] <= 1.80)
                                                        Poor
                                                    @else
                                                        Invalid Range
                                                    @endif
                                                </td>
                                            </tr>
                                            @php
                                                $currentCriteria = $result->criteria;
                                            @endphp
                                        @endif
                                    @endforeach
                                    <tr>
                                        <td colspan="1" style="font-weight: bold; color: red;">OverAll Average:</td>
                                        <td class="text-center" style="font-weight: bold; color: green;">
                                            {{ number_format($overallMeanCriteria, 2) }}
                                        </td>
                                        <td class="text-center" style="font-weight: bold; color: green;" title="Verbal Description">
                                            @if ($overallMeanCriteria >= 4.21 && $overallMeanCriteria <= 5.00)
                                                Excellent
                                            @elseif ($overallMeanCriteria >= 3.41 && $overallMeanCriteria <= 4.20)
                                                Very Good
                                            @elseif ($overallMeanCriteria >= 2.61 && $overallMeanCriteria <= 3.40)
                                                Good
                                            @elseif ($overallMeanCriteria >= 1.81 && $overallMeanCriteria <= 2.60)
                                                Fair
                                            @elseif ($overallMeanCriteria >= 1.00 && $overallMeanCriteria <= 1.80)
                                                Poor
                                            @else
                                                Invalid Range
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="box" id="analytics_category">
                    <div class="analytics card-body px-0 pt-0 pb-2">
                        <div class="card-header" style="margin-bottom: 10px;">
                            <h6>Category</h6>
                        </div>
                        <div class="chart-container">
                            <canvas id="myPieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="box" style="margin-top: 10px;">
                    <div class="criteria-info" id="recomsug">
                    <p>In the tabulation of data, the lowest criteria is 
                        <strong style="font-style: italic; color: red;">
                            {{ implode(', ', $lowestCriteria) }} - {{ number_format($lowestMean, 2) }}%
                        </strong>, 
                        and accompanying this finding are the following recommendations and suggestions:
                    </p>
                        <br>
                        <p><strong>Recommendation: </strong>{{ implode(' ', $recommendations) }}</p>
                        <br>
                        <p><strong>Suggestion: </strong>{{ implode(' ', $suggestions) }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-8" style="margin-top: 20px;">
                <div class="box" id="ave_sect">
                    <div class="analytics card-body px-0 pt-0 pb-2">
                    <div class="card-header" style="margin-bottom: 10px;">
                            <h6>Average Per Section</h6>
                        </div>
                        <div class="chart-container">
                            <canvas id="meanSection"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" style="margin-top: 20px;">
                <div class="box" id="entry">
                    <div class="analytics card-body px-0 pt-0 pb-2">
                        <div class="card-header" style="margin-bottom: 10px;">
                            <h6>Number of Evaluation Entry</h6>
                        </div>
                        <div class="chart-container d-flex justify-content-center align-items-center">
                            <div class="circle">
                                {{ $countStudent }}
                            </div>
                        </div>
                        <hr>
                        <div class="card-header" style="margin-bottom: 30px;">
                            <h6>Transactions</h6>
                        </div>
                        <div class="chart-container">
                            <div class="trans">
                                <strong>See here the transaction list 👉</strong>
                                <a href="{{ route('transactions', ['facultyName' => $facultyId, 'subjectName' => $subjectId, 'program' => $programId]) }}">Click Me</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="box" style="margin-top: 20px;" id="sentiment_comment">
                    <div class="comment card-body px-0 pt-0 pb-2">
                        <div class="card-header" style="margin-bottom: 20px;">
                            <h6>Comment</h6>
                        </div>
                        <div class="term-container">
                            <div class="sentiment-container">
                                <div class="sentiment-category">
                                    <h6>Positive Words:</h6>
                                    <div class="positive">
                                        <div class="comment-row">
                                            @foreach($positives as $comment)
                                                @foreach(explode(' ', $comment->word) as $word)
                                                    <span class="comment-word">{{ $word }}</span>
                                                @endforeach
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="sentiment-category">
                                    <h6>Negative Words:</h6>
                                    <div class="negative">
                                        <div class="comment-row">
                                            @foreach($negatives as $comment)
                                                @foreach(explode(' ', $comment->word) as $word)
                                                    <span class="comment-word">{{ $word }}</span>
                                                @endforeach
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="sentiment-category">
                                    <h6>Neutral Words:</h6>
                                    <div class="neutral">
                                        <div class="comment-row">
                                            @foreach($neutrals as $comment)
                                                @foreach(explode(' ', $comment->word) as $word)
                                                    <span class="comment-word">{{ $word }}</span>
                                                @endforeach
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box" style="margin-top: 20px;" id="analysis">
                    <div class="comment card-body px-0 pt-0 pb-2">
                        <div class="card-header" style="margin-bottom: 10px;">
                            <h6>Sentiment Analysis</h6>
                        </div>
                        <div class="chart-analysis">
                            <canvas id="sentimentChart" width="400" height="150"></canvas>
                        </div>
                        <div class="analysis" style="margin-top: 20px; border-top: 1px solid">
                            <div class="text" style="margin-top: 32px;">
                                <h6>Sentiment: {{$concludeSentiment}}</h6>
                                <h6>Analysis:
                                @if ($concludeSentiment > 0)
                                    The overall sentiment is positive.
                                @elseif ($concludeSentiment < 0)
                                    The overall sentiment is negative.
                                @else
                                    The overall sentiment is neutral.
                                @endif
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <div class="row" id="row">
                <div class="col-md-6" id="col-md-6">
                    <div class="box" style="margin-top: 20px;" id="strength">
                        <div class="comment card-body px-0 pt-0 pb-2">
                            <div class="card-header" style="margin-bottom: 10px;">
                                <h6>Strength Characteristics</h6>
                            </div>
                            <div class="chart-analysis">
                                <ul class="mean-list">
                                    @foreach($responses as $strength)
                                        <li class="text-left" style="font-weight: bold;">{{ $strength->strength }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" id="col-md-6">
                    <div class="box" style="margin-top: 20px;" id="weak">
                        <div class="comment card-body px-0 pt-0 pb-2">
                            <div class="card-header" style="margin-bottom: 10px;">
                                <h6>Weakness Characteristics</h6>
                            </div>
                            <div class="chart-analysis">
                                <ul class="mean-list">
                                    @foreach($responses as $weak)
                                        <li class="text-left" style="font-weight: bold;">{{ $weak->weak }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
 var criteriaMeanArray = @json(array_map(function($value) {
        return number_format($value, 2);
    }, $criteriaMean->toArray()));
    
    var criteriaData = Object.entries(criteriaMeanArray);


function getRandomColor() {
    var letters = '0123456789ABCDEF';
    var color = '#';
    for (var i = 0; i < 6; i++) {
        color += letters[Math.floor(Math.random() * 16)];
    }
    return color;
}

// Pie chart data
var pieChartData = {
    labels: criteriaData.map(entry => `${entry[0]}: ${entry[1]}`),
    datasets: [{
        data: criteriaData.map(entry => entry[1]),
        backgroundColor: criteriaData.map(entry => getRandomColor()),
        borderColor: 'rgba(255, 255, 255, 1)',
        borderWidth: 5,
    }]
};

var pieChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'left',
            align: 'end',
            labels: {
                boxWidth: 20, 
            },
        }
    }
};

var ctx = document.getElementById('myPieChart').getContext('2d');

var myPieChart = new Chart(ctx, {
    type: 'pie',
    data: pieChartData,
    options: pieChartOptions
});
</script>


<script>
var sectionMeans = {!! json_encode($sectionMeans) !!};
var sectionLabels = {!! json_encode($sectionLabels) !!};

var ctxBar = document.getElementById('meanSection').getContext('2d');
var sectionMeanChart = new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: sectionLabels,
        datasets: [{
            label: 'Section',
            data: sectionMeans,
            backgroundColor: sectionLabels.map(entry => getRandomColor()),
            borderWidth: 2,
        }]
    },
    options: {
        scales: {
            x: {
                beginAtZero: true
            },
            y: {
                beginAtZero: true,
                reverse: false,
            }
        }
    }
});
</script>

<script>
// var sectionMeans = {!! json_encode($sectionMeans) !!};
// var sectionLabels = {!! json_encode($sectionLabels) !!};

// var ctxBar = document.getElementById('meanSection').getContext('2d');
// var sectionMeanChart = new Chart(ctxBar, {
//     type: 'bar',
//     data: {
//         labels: sectionLabels,
//         datasets: [{
//             label: 'Section',
//             data: sectionMeans,
//             backgroundColor: sectionLabels.map(entry => getRandomColor()),
//             borderWidth: 2,
//         }]
//     },
//     options: {
//         scales: {
//             x: {
//                 beginAtZero: true
//             },
//             y: {
//                 beginAtZero: true,
//                 reverse: false,
//             }
//         },
//         plugins: {
//             legend: {
//                 display: false
//             },
//             datalabels: {
//                 anchor: 'end',
//                 align: 'end',
//                 color: 'black',
//                 formatter: function(value, context) {
//                     return value.toFixed(2); // Adjust the number of decimal places as needed
//                 }
//             }
//         }
//     }
// });

// function getRandomColor() {
//     // Function to generate a random color (you can customize it)
//     var letters = '0123456789ABCDEF';
//     var color = '#';
//     for (var i = 0; i < 6; i++) {
//         color += letters[Math.floor(Math.random() * 16)];
//     }
//     return color;
// }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Get the counts from the PHP variable
        var positiveCount = {{ $totalSentiment[0]->positive }};
        var negativeCount = {{ $totalSentiment[0]->negative }};

        // Get the canvas element
        var ctx = document.getElementById('sentimentChart').getContext('2d');

        // Create the chart
        var chart = new Chart(ctx, {
            type: 'bubble', 
            data: {
                labels: ['Positive', 'Negative'],
                datasets: [{
                    label: 'Sentiment Counts',
                    data: [{
                        x: 0.1, // X-coordinate for 'Positive'
                        y: positiveCount, // Y-coordinate for 'Positive'
                        r: positiveCount // Radius for 'Positive'
                    }, {
                        x: 0.9,
                        y: negativeCount,
                        r: negativeCount
                    }],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.2)', // Positive color
                        'rgba(255, 99, 132, 0.2)', // Negative color
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 99, 132, 1)',
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    x: {
                        beginAtZero: true,
                        max: 1
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>


<script>
function printPage() {
    // Hide graphs before printing
    document.querySelectorAll('.chart-container').forEach(function(element) {
        element.style.display = 'none';
    });

    // Print only the content inside the 'printcontent' div
    var printContent = document.querySelector('.printcontent');
    var printWindow = window.open('', '_blank');
    
    if (printWindow && printContent) {
        printWindow.document.open();
        printWindow.document.write('<html><head><link rel="stylesheet" type="text/css" href="{{ asset("assets/css/print_result.css") }}" media="print"><title>Summary Report</title></head><body>' + printContent.innerHTML + '</body></html>');
        printWindow.document.close();

        // loaded before printing
        printWindow.onload = function () {
            //content to load
            setTimeout(function () {
                printWindow.print();
                printWindow.onafterprint = function () {
                    printWindow.close();
                    
                    document.querySelectorAll('.chart-container').forEach(function(element) {
                        element.style.display = 'block';
                    });
                };
            }, 500);
        };
    } else {
        console.error("Print window or print content not found.");
    }
}
</script>

@endsection

