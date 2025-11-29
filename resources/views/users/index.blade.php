<x-layouts.app :title="__('Users | List')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <div class="overflow-hidden w-full overflow-x-auto rounded-radius">
            <table class="w-full text-left text-sm text-on-surface dark:text-on-surface-dark">
                <thead class=" bg-surface-alt text-sm text-on-surface-strong dark:bg-surface-dark-alt dark:text-on-surface-dark-strong">
                    <tr>
                        <th scope="col" class="p-4 font-semibold">User ID</th>
                        <th scope="col" class="p-4">Name</th>
                        <th scope="col" class="p-4">Email</th>
                        <th scope="col" class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline dark:divide-outline-dark">
                    @forelse ( $users as $user )
                        <tr>
                            <td class="p-4">{{ $user->id }}</td>
                            <td class="p-4">{{ $user->name }}</td>
                            <td class="p-4">{{ $user->email }}</td>
                            <td class="flex items-center p-4 space-x-3">
                                <a href="{{ route('users.edit', $user) }}" class="font-medium text-primary underline-offset-2 hover:underline focus:underline focus:outline-hidden dark:text-primary-dark">
                                    Edit
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('users.destroy', $user) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this article?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="cursor-pointer font-medium text-red-600 underline-offset-2 hover:underline focus:underline focus:outline-hidden dark:text-red-500"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="text-center">
                            <td class="p-4" colspan="4">No Data</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
        <div>
            {{ $users->links() }}
        </div>
    </div>
</x-layouts.app>
