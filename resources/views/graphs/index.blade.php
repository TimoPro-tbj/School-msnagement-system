<x-layout>

@php

function compactNum($num)
{
    if ($num >= 1000000000) {
        return round($num / 1000000000, 1) . 'B';
    }

    if ($num >= 1000000) {
        return round($num / 1000000, 1) . 'M';
    }

    if ($num >= 1000) {
        return round($num / 1000, 1) . 'K';
    }

    return number_format($num);
}

$totalActivities = 0;

foreach ($graphs as $graph) {

    $totalActivities += !empty($graph['values'])
        ? end($graph['values'])
        : 0;
}

@endphp

<style>

:root{
    --primary:#2563eb;
    --success:#10b981;
    --warning:#f59e0b;
    --purple:#7c3aed;
    --card:#ffffff;
    --bg:#f8fafc;
    --text:#0f172a;
    --muted:#64748b;
}

.analytics-wrapper{
    max-width:1600px;
    margin:auto;
    padding:25px;
}

.analytics-header{
    text-align:center;
    margin-bottom:35px;
}

.analytics-header h1{
    font-size:3rem;
    font-weight:800;
    margin:0;
    color:var(--text);
}

.analytics-header p{
    color:var(--muted);
    margin-top:10px;
}

.last-update{
    margin-top:10px;
    color:#94a3b8;
    font-size:.85rem;
}

.period-switcher{
    margin-top:20px;
    display:inline-flex;
    background:white;
    border-radius:999px;
    padding:6px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.period-btn{
    text-decoration:none;
    color:#64748b;
    padding:12px 22px;
    border-radius:999px;
    font-weight:700;
    transition:.3s;
}

.period-btn.active{
    background:linear-gradient(
        135deg,
        #2563eb,
        #4f46e5
    );
    color:white;
}

.summary-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:30px;
}

.summary-card{
    padding:24px;
    color:white;
    border-radius:24px;
    box-shadow:0 15px 35px rgba(0,0,0,.08);
}

.total-card{
    background:linear-gradient(
        135deg,
        #7c3aed,
        #a855f7
    );
}

.students-card{
    background:linear-gradient(
        135deg,
        #2563eb,
        #60a5fa
    );
}

.teachers-card{
    background:linear-gradient(
        135deg,
        #10b981,
        #34d399
    );
}

.courses-card{
    background:linear-gradient(
        135deg,
        #f59e0b,
        #fbbf24
    );
}

.summary-label{
    font-size:.9rem;
}

.summary-number{
    margin-top:10px;
    font-size:3rem;
    font-weight:800;
}

.chart-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(500px,1fr));
    gap:25px;
}

.chart-card{
    background:white;
    border-radius:24px;
    padding:24px;
    box-shadow:0 10px 30px rgba(15,23,42,.08);
}

.chart-head{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
}

.chart-title{
    font-size:1.4rem;
    font-weight:800;
    color:#0f172a;
}

.chart-value{
    font-size:3rem;
    font-weight:800;
    line-height:1;
}

.students{
    color:#2563eb;
}

.teachers{
    color:#10b981;
}

.courses{
    color:#f59e0b;
}

.period-badge{
    padding:8px 15px;
    border-radius:999px;
    background:#eff6ff;
    color:#2563eb;
    font-size:.75rem;
    font-weight:700;
}

.chart-container{
    margin-top:20px;
    height:340px;
}

.stats{
    margin-top:20px;
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:12px;
}

.stat{
    background:#f8fafc;
    border-radius:14px;
    padding:12px;
}

.stat span{
    display:block;
    color:#64748b;
    font-size:.75rem;
}

.stat strong{
    display:block;
    margin-top:4px;
    color:#0f172a;
}

.progress{
    height:8px;
    background:#e5e7eb;
    border-radius:999px;
    overflow:hidden;
    margin-top:16px;
}

.progress-bar{
    height:100%;
}

@media(max-width:1200px){

    .summary-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .chart-grid{
        grid-template-columns:1fr;
    }
}

@media(max-width:768px){

    .analytics-wrapper{
        padding:15px;
    }

    .analytics-header h1{
        font-size:2rem;
    }

    .summary-grid{
        grid-template-columns:1fr;
    }

    .stats{
        grid-template-columns:repeat(2,1fr);
    }

    .chart-container{
        height:250px;
    }

    .chart-head{
        flex-direction:column;
        gap:12px;
    }

    .period-switcher{
        width:100%;
        overflow:auto;
        justify-content:center;
    }

}
</style>
<div class="analytics-wrapper">

    <div class="analytics-header">

        <h1>📊 Growth Analytics Dashboard</h1>

        <p>
            Monitor Students, Teachers and Courses growth over time
        </p>

        <div class="last-update">
            Last Updated • {{ now()->format('d M Y H:i') }}
        </div>

        <div class="period-switcher">

            @foreach(['daily','monthly','yearly'] as $option)

                <a
                    href="{{ request()->fullUrlWithQuery(['period'=>$option]) }}"
                    class="period-btn {{ $period === $option ? 'active' : '' }}"
                >
                    {{ ucfirst($option) }}
                </a>

            @endforeach

        </div>

    </div>

    <div class="summary-grid">

        <div class="summary-card total-card">

            <div class="summary-label">
                Total Activities
            </div>

            <div class="summary-number">
                {{ compactNum($totalActivities) }}
            </div>

        </div>

        @foreach($graphs as $index => $graph)

            @php
                $latest = !empty($graph['values'])
                    ? end($graph['values'])
                    : 0;
            @endphp

            <div class="summary-card

                {{ $index == 0 ? 'students-card' : '' }}
                {{ $index == 1 ? 'teachers-card' : '' }}
                {{ $index == 2 ? 'courses-card' : '' }}

            ">

                <div class="summary-label">
                    {{ $graph['label'] }}
                </div>

                <div class="summary-number">
                    {{ compactNum($latest) }}
                </div>

            </div>

        @endforeach

    </div>

    <div class="chart-grid">

        @foreach($graphs as $index => $graph)

            @php

                $values = $graph['values'];

                $current = count($values)
                    ? end($values)
                    : 0;

                $average = count($values)
                    ? array_sum($values) / count($values)
                    : 0;

                $maximum = count($values)
                    ? max($values)
                    : 0;

                $minimum = count($values)
                    ? min($values)
                    : 0;

                $previous = count($values) > 1
                    ? $values[count($values)-2]
                    : 0;

                $growth = $previous > 0
                    ? (($current - $previous) / $previous) * 100
                    : 0;

            @endphp

            <div class="chart-card">

                <div class="chart-head">

                    <div>

                        <div class="chart-title">
                            {{ $graph['label'] }}
                        </div>

                        <div class="chart-value

                            {{ $index == 0 ? 'students' : '' }}
                            {{ $index == 1 ? 'teachers' : '' }}
                            {{ $index == 2 ? 'courses' : '' }}

                        ">
                            {{ compactNum($current) }}
                        </div>

                    </div>

                    <div class="period-badge">
                        {{ ucfirst($period) }}
                    </div>

                </div>

                @if(count($graph['labels']) > 0)

                    <div class="chart-container">
                        <canvas id="chart-{{ $index }}"></canvas>
                    </div>

                @else

                    <div class="empty-state">

                        <div class="icon">
                            📈
                        </div>

                        <p>
                            No data available
                        </p>

                    </div>

                @endif

                <div class="stats">

                    <div class="stat">
                        <span>Current</span>
                        <strong>{{ compactNum($current) }}</strong>
                    </div>

                    <div class="stat">

                        <span>Growth</span>

                        <strong
                            style="
                                color:
                                {{ $growth >= 0 ? '#10b981' : '#ef4444' }};
                            "
                        >

                            {{ $growth >= 0 ? '▲' : '▼' }}

                            {{ number_format(abs($growth), 1) }}%

                        </strong>

                    </div>

                    <div class="stat">
                        <span>Average</span>
                        <strong>{{ compactNum($average) }}</strong>
                    </div>

                    <div class="stat">
                        <span>Maximum</span>
                        <strong>{{ compactNum($maximum) }}</strong>
                    </div>

                    <div class="stat">

                        <span>Trend</span>

                        <strong>

                            @if($growth >= 25)

                                🚀 Strong

                            @elseif($growth >= 5)

                                📈 Rising

                            @elseif($growth > -5)

                                ➖ Stable

                            @else

                                📉 Falling

                            @endif

                        </strong>

                    </div>

                </div>

                <div class="progress">

                    <div
                        class="progress-bar"
                        style="
                            width:{{ min(abs($growth),100) }}%;
                            background:
                            {{ $growth >= 0 ? '#10b981' : '#ef4444' }};
                        "
                    ></div>

                </div>

            </div>

        @endforeach

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const graphs = @json($graphs);

const chartConfigs = [

    {
        type:'line',
        fill:true,
        border:'#2563eb',
        background:'rgba(37,99,235,.15)'
    },

    {
        type:'line',
        fill:false,
        border:'#10b981',
        background:'rgba(16,185,129,.15)'
    },

    {
        type:'bar',
        fill:false,
        border:'#f59e0b',
        background:'rgba(245,158,11,.75)'
    }

];

graphs.forEach((graph,index)=>{

    const canvas =
        document.getElementById(
            `chart-${index}`
        );

    if(!canvas){
        return;
    }

    const ctx =
        canvas.getContext('2d');

    const cfg =
        chartConfigs[index] ??
        chartConfigs[0];

    new Chart(ctx,{

        type:cfg.type,

        data:{

            labels:graph.labels,

            datasets:[{

                label:graph.label,

                data:graph.values,

                borderColor:cfg.border,

                backgroundColor:cfg.background,

                fill:cfg.fill,

                tension:0.4,

                borderWidth:4,

                pointRadius:4,

                pointHoverRadius:8

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            plugins:{

                legend:{
                    display:false
                },

                tooltip:{
                    backgroundColor:'#0f172a',
                    titleColor:'#fff',
                    bodyColor:'#fff',
                    padding:12
                }

            },

            scales:{

                x:{
                    grid:{
                        display:false
                    }
                },

                y:{

                    beginAtZero:true,

                    ticks:{

                        callback:function(value){

                            if(value >= 1000000000){
                                return (value / 1000000000).toFixed(1) + 'B';
                            }

                            if(value >= 1000000){
                                return (value / 1000000).toFixed(1) + 'M';
                            }

                            if(value >= 1000){
                                return (value / 1000).toFixed(1) + 'K';
                            }

                            return value;
                        }

                    }

                }

            }

        }

    });

});

</script>

</x-layout>