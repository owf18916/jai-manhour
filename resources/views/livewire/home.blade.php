<div class="w-96 p-4 mx-4 mb-y">
    <select multiple x-data="multiselect">
        <optgroup label="Select Names">
            <option value="1">John</option>
            <option value="2">Peter</option>
            <option value="3">Jane</option>
            <option value="4">Her Name is Very Long</option>
            <option value="5">His Name is Much Much Much Longer</option>
        </optgroup>
    </select>

    <button x-data x-on:click="$dispatch('open-modal')" class="bg-blue-500 rounded-lg px-4 py-2 mt-4 text-white">Modal</button>

    <x-modal>Test Modal</x-modal>
</div>