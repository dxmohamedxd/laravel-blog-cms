<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">


        </h2>
    </x-slot>

    {{-- <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}

                </div>
            </div>
        </div>
    </div> --}}
     <div class="container mt-3">
        <h2>General Statistcs</h2>
            <canvas id="dashboardChart" width="400" height="200"></canvas>
       </div>

<script>

    const status = {
        posts: @json($postCount),
        users: @json($userCount),
        categories: @json($categoryCount)
    };

document.addEventListener('DOMContentLoaded',function loaded(){
    const ctx = document.getElementById('dashboardChart').getContext('2d');
      console.log(ctx)
      console.log(status,36);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Categories','Posts', 'Users'],
            datasets: [{
                label: 'Numbers Posts And Visitors',
                data: [status.categories,status.posts,status.users],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.6)',
                    'rgba(255, 99, 132, 0.6)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth:1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
     })
</script>


</x-app-layout>
