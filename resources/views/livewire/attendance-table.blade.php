<div class="mt-4" wire:poll.3s>
    <x-select wire:model.live="paginate" class="mb-2 rounded-lg text-sm">
        <option value="5">5</option>
        <option value="10">10</option>
        <option value="15">15</option>
    </x-select>
    <table class="w-full">
        <thead>
            <tr>
                <th class="px-4 py-2 whitespace-nowrap border border-spacing-1 text-center">#</th>
                <th class="px-4 py-2 whitespace-nowrap border border-spacing-1 text-center">Action</th>
                <th
                    x-on:click="$wire.sortField('job_batches_id')"
                    class="px-4 py-2 whitespace-nowrap border border-spacing-1 text-center cursor-pointer flex justify-between">
                    Job ID <x-sort :$sortDirection :$sortBy field="job_batches_id" />
                </th>
                <th class="px-4 py-2 whitespace-nowrap border border-spacing-1 text-center cursor-pointer">Job Name</th>
                <th class="px-4 py-2 whitespace-nowrap border border-spacing-1 text-center cursor-pointer">Status</th>
                <th
                    x-on:click="$wire.sortField('created_at')"
                    class="px-4 py-2 whitespace-nowrap border border-spacing-1 text-center cursor-pointer flex justify-between">
                    Start <x-sort :$sortDirection :$sortBy field="created_at" />
                </th>
                <th class="px-4 py-2 whitespace-nowrap border border-spacing-1 text-center cursor-pointer">Finish</th>
                <th class="px-4 py-2 whitespace-nowrap border border-spacing-1 text-center cursor-pointer">Durasi</th>
            </tr>
            <tr>
                <td class="px-4 py-2 border border-spacing-1"></td>
                <td class="px-4 py-2 border border-spacing-1"></td>
                <td class="px-4 py-2 border border-spacing-1">
                    <x-input wire:model.live.debounce.500ms="job_batches_id" type="search" class="w-full text-sm"/>
                </td>
                <td class="px-4 py-2 border border-spacing-1">
                    <x-input wire:model.live.debounce.500ms="name" type="search" class="w-full text-sm"/>
                </td>
                <td class="px-4 py-2 border border-spacing-1"></td>
                <td class="px-4 py-2 border border-spacing-1"></td>
                <td class="px-4 py-2 border border-spacing-1"></td>
                <td class="px-4 py-2 border border-spacing-1"></td>
            </tr>
        </thead>
        <tbody>
            @isset($jobs)
                @forelse ($jobs as $job)
                <tr>
                    <td class="p-2 border border-spacing-1 text-center">{{ $loop->iteration }}</td>
                    <td class="p-2 border border-spacing-1 text-center">                          
                        @foreach ($job->downloadables as $downloadable)
                            @if ($downloadable->file_existence)                                
                                <x-success-button
                                    x-data="{ isLoading : false }"
                                    x-on:click="$dispatch(
                                        'download-button-clicked',
                                        { fileName: `{{ $downloadable->file }}` });
                                        isLoading = true">

                                        <svg
                                            x-cloak
                                            x-show.transition.opacity="isLoading"
                                            x-on:download-completed.window="isLoading = false"
                                            class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>

                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 me-2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                        </svg>                                
                                        <span>CSV </span>
                                </x-success-button>
                            @endif
                        @endforeach
                    </td>
                    <td class="p-2 border border-spacing-1 text-center">{{ $job->job_batches_id }}</td>
                    <td class="p-2 border border-spacing-1">{{ $job->batch->name }}</td>
                    <td class="p-2 border border-spacing-1 text-center">
                        @if ($job->batch->status === 'Proses gagal')
                        <x-danger-badge>{{ $job->batch->status }}</x-danger-badge>
                        @elseif($job->batch->status === 'Proses berhasil')
                        <x-success-badge>{{ $job->batch->status }}</x-success-badge>
                        @else
                        <x-secondary-badge>{{ $job->batch->status }}</x-secondary-badge>
                        @endif
                    </td>
                    <td class="p-2 border border-spacing-1 text-center">{{ \Carbon\Carbon::parse($job->started_at)->format('d-m-Y H:i:s') }}</td>
                    <td class="p-2 border border-spacing-1 text-center">
                        @if ($job->batch->pending_jobs === 0 && $job->batch->failed_jobs === 0)
                        <x-success-badge>                              
                            <span>
                                {{ \Carbon\Carbon::parse($job->batch->finished_at)->addHours(7)->format('d-m-Y H:i:s') }}
                            </span>
                        </x-success-badge> 
                        @endif
                    </td>
                    <td class="p-2 border border-spacing-1 text-center">
                        @if ($job->batch->pending_jobs === 0 && $job->batch->failed_jobs === 0)
                        <x-secondary-button >   
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 me-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>                        
                            <span>
                                {{ 
                                    \Carbon\Carbon::parse($job->started_at)->diffInSeconds(\Carbon\Carbon::parse($job->batch->finished_at)) }}<small>s</small>
                            </span>
                        </x-secondary-button> 
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-2 border border-spacing-1 text-center">Tidak ada data.</td>
                </tr>
                @endforelse
            @endisset
        </tbody>

    </table>
    
    <div class="mt-4">{{ $jobs->onEachSide(1)->links() }}</div>
</div>

