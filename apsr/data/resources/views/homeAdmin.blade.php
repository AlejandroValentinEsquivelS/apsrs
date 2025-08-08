
@include('includes.header')



<?php 
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
// Grafica uno, detalle de utilidad
$grafica = json_decode(file_get_contents($baseAPSRAPI.'grafica/proyectos/utilidad'));

?>

<canvas id="barchart_values"></canvas>

<script type="text/javascript">
        var ctx = document.getElementById('barchart_values').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    <?php
                       foreach($grafica as $row){
                           echo "'".$row->nombre."',";
                       }
                   ?>
                ],
                datasets: [{
                    label: 'Utilidad: $',
                    data: [
                        <?php
                            foreach($grafica as $row){
                                echo "'".$row->utilidad."',";
                            }
                        ?>
                    ],
                    backgroundColor: [
                        <?php
                            foreach($grafica as $row){
                                echo "'rgba(54, 162, 235, 0.2)',";
                            }
                        ?>
                    ],
                    borderColor: [
                        <?php
                            foreach($grafica as $row){
                                echo "'rgba(54, 162, 235, 1)',";
                            }
                        ?>
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        },
                        scaleLabel: {
                            display: true,
                            labelString: 'Utilidad'
                        }
                    }],

                    xAxes: [{
                        scaleLabel: {
                            display: true,
                            labelString: 'Nombre del proyecto'
                        }
                    }]
                },
                title: {
                    display: true,
                    text: '10 Principales Proyectos'
                }
            }
        });
</script>

