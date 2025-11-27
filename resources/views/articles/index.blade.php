<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="overflow-hidden w-full overflow-x-auto rounded-radius">
            <table class="w-full text-left text-sm text-on-surface dark:text-on-surface-dark">
                <thead class=" bg-surface-alt text-sm text-on-surface-strong dark:bg-surface-dark-alt dark:text-on-surface-dark-strong">
                    <tr>
                        <th scope="col" class="p-4">Title</th>
                        <th scope="col" class="p-4">Author</th>
                        <th scope="col" class="p-4">Published</th>
                        <th scope="col" class="p-4">Created At</th>
                        <th scope="col" class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline dark:divide-outline-dark">
                    @forelse ( $articles as $article )
                        <tr>
                            <td class="p-4">{{ $article->title }}</td>
                            <td class="p-4">{{ $article->author->name }}</td>
                            <td class="p-4">{{ $article->is_published ? 'Yes' : 'No' }}</td>
                            <td class="p-4">{{ $article->created_at->format('Y-m-d') }}</td>
                            <td class="p-4"></td>
                        </tr>
                    @empty
                        <tr class="text-center">
                            <td class="p-4" colspan="5">No Data</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
        <div>
            {{ $articles->links() }}
        </div>
    </div>
</x-layouts.app>
