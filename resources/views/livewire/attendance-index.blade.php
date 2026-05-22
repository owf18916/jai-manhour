<div class="my-4 mx-auto w-full">
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between bg-gray-50 mt-4 overflow-hidden shadow-xl sm:rounded-lg p-4">
                <div>
                    <h1 class="text-2xl">Kalkulator Attn. Hour</h1>
                    <p class="mb-3 text-gray-500 dark:text-gray-400 p-2">
                        Rule file excel :
                        <br>
                        1. Tidak boleh ada spasi dibelakang kata/kalimat untuk kolom status
                        <br>
                        3. Urutan kolom -- <small class="text-sm text-gray-700 font-semibold">NIK, NAMA, CCCODE, DATE, SHIFT, SCAN, STATUS, JOB, WORKING HOUR, OVERTIME HOUR</small>
                        <br>
                        2. Pastikan file berformat csv
                    </p>
                </div>
                
                <x-forms.upload />
            </div>

            <livewire:attendance-table />
        </div>
    </div>

</div>