<div>


    <h3>Delete Task</h3>


    <p>
        Are you sure you want to delete
        <strong>{{ $task->title }}</strong>?
    </p>


    <p>This action cannot be undone.</p>


    <form id="delete-task-form" data-id="{{ $task->id }}">


        @csrf


        @method('DELETE')


        <button type="submit" class="cursor-pointer rounded-[5px] bg-[#dc2626] px-[16px] py-[10px] text-white">
            Confirm Delete
        </button>


        <button type="button" class="cursor-pointer rounded-[5px] bg-[#e5e7eb] px-[16px] py-[10px] text-[20px]" data-modal-close>
            Cancel
        </button>


    </form>


</div>