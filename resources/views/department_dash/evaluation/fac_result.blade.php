@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets1/css/result.css') }}">


<div class="container-fluid py-4">
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">

            <div style="display: flex; align-items: center;">
                <!-- Logo on the left side -->
                <img src="{{ asset('assets/images/logo.png') }}" class="logo" alt="Logo Description">
            
                <div>
                        <h5>Summary Report</h5>
                        <p>Student’s Assessment of Faculty Teaching Performance</p>
                        @foreach($details as $detail)
                            <p>{{ $detail->semester }} Semester - {{ $detail->school_year }}</p>
                        @endforeach
                </div>
            </div>
            <hr>

            <div class="card_header">
                <div class="detail-item">
                    <h6>Name:</h6>
                    <span>{{ $facultyName }}</span>
                </div>
                <div class="detail-item">
                    <h6>Subject:</h6>
                    <span>{{ $subjectName }}</span>
                </div>
            </div>
            <hr>

            <div class="card-body px-1 pt-0 pb-3">
                <table class="table" style="margin-top: 20px;">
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
                            <td class="text-center" data-label="Score">5</td>
                            <td class="text-center" data-label="Mean Ranges">4.21 - 5.00</td>
                            <td class="text-center" data-label="Description">Excellent</td>
                            <td class="text-left" data-label="Interpretation">The teacher always exhibits the quality being rated.</td>
                        </tr>
                        <tr>
                            <td class="text-center" data-label="Score">4</td>
                            <td class="text-center" data-label="Mean Ranges">3.41 - 4.20</td>
                            <td class="text-center" data-label="Description">Very Good</td>
                            <td class="text-left" data-label="Interpretation">The teacher most of the time exhibits the quality being rated.</td>
                        </tr>
                        <tr>
                            <td class="text-center" data-label="Score">3</td>
                            <td class="text-center" data-label="Mean Ranges">2.61 - 3.40</td>
                            <td class="text-center" data-label="Description">Good</td>
                            <td class="text-left" data-label="Interpretation">The teacher sometimes exhibits the quality being rated.</td>
                        </tr>
                        <tr>
                            <td class="text-center" data-label="Score">2</td>
                            <td class="text-center" data-label="Mean Ranges">1.81 - 2.60</td>
                            <td class="text-center" data-label="Description">Fair</td>
                            <td class="text-left" data-label="Interpretation">The teacher seldom exhibits the quality being rated.</td>
                        </tr>
                        <tr>
                            <td class="text-center" data-label="Score">1</td>
                            <td class="text-center" data-label="Mean Ranges">1.00 - 1.80</td>
                            <td class="text-center" data-label="Description">Poor</td>
                            <td class="text-left" data-label="Interpretation">The teacher sometimes exhibits the quality being rated.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-body px-0 pt-0 pb-2">
                <table class="table table-bordered" style="margin-top: 20px;">
                    <thead>
                        <tr class="table-secondary">
                            <th class="text-center" scope="col">No.</th>
                            <th class="text-center" scope="col">Criteria</th>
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
                                    <td class="table-info" colspan="2" style="font-weight: bold;">{{ $result->criteria }}</td>
                                    <td class="text-center" style="font-weight: bold; color: red;">
                                        {{ number_format($criteriaMean[$result->criteria], 2) }}
                                    </td>
                                    <td class="text-center" style="font-weight: bold; color: red;">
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
                            <!-- Display question row -->
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-left"></td>
                                <td class="text-left">{{ $result->question }}</td>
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
                            <td colspan="2" style="font-weight: bold;">General Average:</td>
                            <td class="text-center"></td>
                            <td class="text-center" style="font-weight: bold; color: red;">
                                {{ number_format($overallMean, 2) }}
                            </td>
                            <td class="text-center" style="font-weight: bold; color: red;" title="Verbal Description">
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

            <div class="comment card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-hover" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-left text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Some Comments:</th>
                                <th class="text-left text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sentiments as $sentimentData)
                                <tr>
                                    <td class="text-left text-uppercase text-secondary text-xs font-weight-bold">
                                        {{ $sentimentData['comment'] }}
                                    </td>
                                    <td class="text-left text-uppercase text-secondary text-xs font-weight-bold">
                                        Sentiment: {{ $sentimentData['sentiment'] }}
                                    </td>
                                </tr>
                            @endforeach

                            @if (empty($sentiments))
                                <tr>
                                    <td class="text-left text-uppercase text-secondary text-xs font-weight-bold">No comments available.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
