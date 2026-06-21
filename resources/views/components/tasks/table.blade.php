<div class="mt-[6px] w-full">
    <table class="w-full table-fixed border-collapse">
        <thead>
            <tr class="h-20 border-b border-[#E5E7EB] text-left text-[14px] text-black">
                <th class="align-middle text-[18px] leading-[16px] font-normal">Task name</th>
                <th class="align-middle text-[18px] leading-[16px] font-normal">Description</th>
                <th class="align-middle text-[18px] leading-[16px] font-normal">
                    <div class="flex gap-2.5 font-normal">
                        <p>Created at</p>
                        <img src="{{asset('images/tasks/asc_desc.svg')}}" alt="asc desc icon" class="w-2.5 h-5">
                    </div>
                </th>
                <th class="align-middle text-[18px] leading-[16px]">
                     <div class="flex gap-2.5 font-normal">
                        <p>Due Date</p>
                        <img src="{{asset('images/tasks/asc_desc.svg')}}" alt="asc desc icon" class="w-2.5 h-5">
                    </div>
                </th>
                <th class="align-middle text-[18px] leading-[16px] font-normal">Actions</th>
            </tr>
        </thead>

        <tbody>
            @for ($row = 1; $row <= 5; $row++)
                <tr class="text-[#6A737D]">
                    <td class="truncate p-6">
                        Call Jim and ask about the quote
                    </td>

                    <td class="truncate p-6">
                        Systematic characterization and documentation
                    </td>

                    <td class="p-6">
                        23/06/2013
                    </td>

                    <td class="p-6 pr-4 {{ $row === 4 ? 'text-red-500' : '' }}">
                        23/06/2013
                    </td>

                    <td class="py-6">
                        <div class="flex items-center gap-6 text-[#2F363D] underline">
                            <button type="button">Delete</button>
                            <a href="#">Edit</a>
                            <a href="#">Show</a>
                        </div>
                    </td>
                </tr>
            @endfor
        </tbody>
    </table>
</div>