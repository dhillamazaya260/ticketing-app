<x-layouts.admin title="Detail Event">
    <div class="container mx-auto p-10">
        @if (session('success'))
            <div class="toast toast-bottom toast-center z-50">
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
            <script>
                setTimeout(() => document.querySelector('.toast')?.remove(), 3000)
            </script>
        @endif

        @if ($errors->any())
            <div class="alert alert-error mb-4">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body space-y-4">
                <h2 class="card-title text-2xl mb-2">Detail Event</h2>

                <div>
                    <label class="label font-semibold">Judul Event</label>
                    <input type="text" class="input w-full" value="{{ $event->judul }}" disabled>
                </div>

                <div>
                    <label class="label font-semibold">Deskripsi</label>
                    <textarea class="textarea h-24 w-full" disabled>{{ $event->deskripsi }}</textarea>
                </div>

                <div>
                    <label class="label font-semibold">Tanggal & Waktu</label>
                    <input type="datetime-local" class="input w-full" value="{{ $event->tanggal_waktu->format('Y-m-d\TH:i') }}" disabled>
                </div>

                <div>
                    <label class="label font-semibold">Lokasi</label>
                    <input type="text" class="input w-full" value="{{ $event->lokasi }}" disabled>
                </div>

                <div>
                    <label class="label font-semibold">Kategori</label>
                    <select class="select w-full" disabled>
                        @foreach ($categories as $category)
                            <option @selected($category->id == $event->kategori_id)>{{ $category->nama }}</option>
                        @endforeach
                    </select>
                </div>

                @if ($event->gambar)
                    <div>
                        <label class="label font-semibold">Preview Gambar</label>
                        <img src="{{ asset($event->gambar) }}" alt="Preview" class="max-w-sm rounded-lg">
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-10">
            <div class="flex">
                <h1 class="text-3xl font-semibold mb-4">List Ticket</h1>
                <button onclick="add_ticket_modal.showModal()" class="btn btn-primary ml-auto">Tambah Ticket</button>
            </div>

            <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="w-1/3">Tipe</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $ticket)
                            <tr>
                                <th>{{ $loop->iteration }}</th>
                                <td>{{ $ticket->tipe }}</td>
                                <td>{{ $ticket->harga }}</td>
                                <td>{{ $ticket->stok }}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary mr-2" onclick="openEditModal(this)"
                                        data-id="{{ $ticket->id }}" data-tipe="{{ $ticket->tipe }}"
                                        data-harga="{{ $ticket->harga }}" data-stok="{{ $ticket->stok }}">Edit</button>
                                    <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)"
                                        data-id="{{ $ticket->id }}">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada ticket tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <dialog id="add_ticket_modal" class="modal">
        <form method="POST" action="{{ route('admin.tickets.store') }}" class="modal-box">
            @csrf
            <input type="hidden" name="event_id" value="{{ $event->id }}">
            <h3 class="text-lg font-bold mb-4">Tambah Ticket</h3>

            <label class="label font-semibold">Tipe Ticket</label>
            <select name="tipe" class="select w-full mb-4" required>
                <option value="" disabled selected>Pilih Tipe Ticket</option>
                <option value="reguler">Regular</option>
                <option value="premium">Premium</option>
            </select>

            <label class="label font-semibold">Harga</label>
            <input type="number" name="harga" min="0" class="input w-full mb-4" required>

            <label class="label font-semibold">Stok</label>
            <input type="number" name="stok" min="0" class="input w-full" required>

            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Tambah</button>
                <button class="btn" type="reset" onclick="add_ticket_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <dialog id="edit_ticket_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('PUT')
            <h3 class="text-lg font-bold mb-4">Edit Ticket</h3>

            <label class="label font-semibold">Tipe Ticket</label>
            <select name="tipe" id="edit_tipe" class="select w-full mb-4" required>
                <option value="reguler">Regular</option>
                <option value="premium">Premium</option>
            </select>

            <label class="label font-semibold">Harga</label>
            <input type="number" name="harga" id="edit_harga" min="0" step="any" class="input w-full mb-4" required>

            <label class="label font-semibold">Stok</label>
            <input type="number" name="stok" id="edit_stok" min="0" class="input w-full" required>

            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" type="reset" onclick="edit_ticket_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')
            <h3 class="text-lg font-bold mb-4">Hapus Ticket</h3>
            <p>Apakah Anda yakin ingin menghapus ticket ini?</p>

            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Hapus</button>
                <button class="btn" type="button" onclick="delete_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openEditModal(button) {
            const { id, tipe, harga, stok } = button.dataset;
            document.querySelector('#edit_ticket_modal form').action = `/admin/tickets/${id}`;
            document.getElementById('edit_tipe').value = tipe;
            document.getElementById('edit_harga').value = harga;
            document.getElementById('edit_stok').value = stok;
            edit_ticket_modal.showModal();
        }

        function openDeleteModal(button) {
            document.querySelector('#delete_modal form').action = `/admin/tickets/${button.dataset.id}`;
            delete_modal.showModal();
        }
    </script>
</x-layouts.admin>