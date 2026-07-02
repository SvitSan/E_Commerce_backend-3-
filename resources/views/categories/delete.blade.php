<div id="deleteModal{{ $category->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="deleteLabel{{ $category->id }}">
    <div class="m-4 w-full max-w-md rounded-3xl bg-[#0f172a] p-6 shadow-2xl border border-white/10">
        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('DELETE')

            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-500/10 text-rose-400 border border-rose-500/20">
                        <i class="fas fa-exclamation-triangle text-xl"></i>
                    </div>
                    <div>
                        <h5 id="deleteLabel{{ $category->id }}" class="text-lg font-bold text-white">
                            Delete Category
                        </h5>
                        <p class="text-sm text-slate-400">This action cannot be undone</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('deleteModal{{ $category->id }}')" class="flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-slate-300 transition hover:border-rose-500/30 hover:bg-rose-500/10 hover:text-rose-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4">
                <div class="flex items-start gap-4">
                    <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-white/5 text-rose-400 border border-white/10">
                        <i class="fas fa-trash text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-white">Are you sure?</h4>
                        <p class="mt-1 text-sm text-slate-400">You are about to delete the category:</p>
                        <div class="mt-3 flex items-center gap-2 rounded-xl bg-white/5 px-3 py-2 border border-white/5">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-cyan-500 to-violet-600 text-xs font-bold text-white">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $category->name }}</p>
                                <p class="text-xs text-slate-400">ID: #{{ $category->id }}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex items-start gap-2 text-sm text-slate-400">
                            <i class="fas fa-info-circle mt-0.5 text-rose-400"></i>
                            <p>This action is permanent and cannot be reversed. All data associated with this category will be deleted.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex gap-3">
                <button 
                    type="button" 
                    onclick="closeModal('deleteModal{{ $category->id }}')"
                    class="btn-secondary flex-1"
                >
                    <i class="fas fa-undo mr-2"></i>
                    Cancel
                </button>
                <button 
                    type="submit" 
                    class="flex-1 rounded-2xl bg-gradient-to-r from-rose-500 to-pink-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-500/20 transition hover:shadow-xl hover:shadow-rose-500/30"
                >
                    <i class="fas fa-trash mr-2"></i>
                    Yes, Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    // Close modal on backdrop click
    document.addEventListener('click', function(e) {
        if (e.target.matches('[id^="deleteModal"]')) {
            e.target.classList.add('hidden');
            e.target.classList.remove('flex');
        }
    });
</script>