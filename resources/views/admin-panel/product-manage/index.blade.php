<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">{{ __('changed_lang.products_list') }}</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.product.create') }}" class="btn btn-dark btn-sm">{{ __('changed_lang.add_more') }}</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('changed_lang.id') }}</th>
                                <th>{{ __('changed_lang.name') }}</th>
                                <th>{{ __('changed_lang.category') }}</th>
                                <th class="text-center">{{ __('changed_lang.manages') }}</th>
                                <th class="text-center">{{ __('changed_lang.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->title }}</td>
                                    <td>
                                        @foreach($product->categories as $category)
                                            <span class="badge bg-primary">{{ $category->category }}</span>
                                        @endforeach
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center">
                                            <button
                                                class="btn btn-sm btn-secondary w-50"
                                                data-bs-toggle="modal"
                                                data-bs-target="#variantsModal{{ $product->id }}">
                                               {{ __('changed_lang.variants') }}
                                            </button>
                                            <button
                                                class="btn btn-sm btn-secondary w-50 manage-faqs-btn"
                                                data-id="{{ $product->id }}">
                                                {{ __('changed_lang.faqs') }}
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square" style="font-size: 1rem; line-height: 1;"></i>
                                            </a>
                                            <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash" style="font-size: 1rem; line-height: 1;"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">{{ __('changed_lang.no_products_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Variants Modal for each product -->
    @foreach ($products as $product)
        <div class="modal fade" id="variantsModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title">Manage Variants — {{ $product->title }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Table: show existing variants -->
                        <table class="table table-bordered mb-3">
                            <thead class="table-dark">
                                <tr>
                                    <th>{{ __('changed_lang.type') }}</th>
                                    <th>{{ __('changed_lang.name') }}</th>
                                    <th>{{ __('changed_lang.price') }}</th>
                                    <th>{{ __('changed_lang.inventory') }}</th>
                                    <th>{{ __('changed_lang.image') }}</th>
                                    <th>{{ __('changed_lang.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($product->variants as $variant)
                                    <tr>
                                        <td>{{ $variant->type }}</td>
                                        <td>{{ $variant->name }}</td>
                                        <td>${{ $variant->price }}</td>
                                        <td>{{ $variant->inventory }}</td>
                                        <td>
                                            <img src="{{ asset($variant->image ?? 'images/default.jpg') }}"
                                                alt="Variant" width="50" height="50" class="rounded">
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.product.variants.edit', ['product' => $product->id, 'variant' => $variant->id]) }}"
                                            class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square" style="font-size: 1rem; line-height: 1;"></i>
                                            </a>
                                            <form action="{{ route('admin.product.variants.delete', ['product' => $product->id, 'variant' => $variant->id]) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash" style="font-size: 1rem; line-height: 1;"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted">{{ __('changed_lang.no_variants_found') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Add Variant Button -->
                        <div class="text-end mb-3">
                            <button type="button" class="btn btn-success btn-sm toggleAddFormBtn"
                                    data-target="#addVariantForm{{ $product->id }}">
                               {{ __('changed_lang.add_new_variant') }}

                            </button>
                        </div>

                        <!-- Add Variant Form (hidden by default) -->
                        <form id="addVariantForm{{ $product->id }}"
                            action="{{ route('admin.product.variants.store', $product->id) }}"
                            method="POST" enctype="multipart/form-data"
                            class="border rounded p-3 bg-light"
                            style="display:none;">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="row g-2">
                                <div class="col-md-3">
                                    <input type="text" name="type" class="form-control" placeholder="Type (e.g. Color)" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="name" class="form-control" placeholder="Name (e.g. Red)" required>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="price" class="form-control" placeholder="Price" required>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="inventory" class="form-control" placeholder="Stock" required>
                                </div>
                                <div class="col-md-2">
                                    <input type="file" name="image" class="form-control" required>
                                </div>
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-success btn-sm">{{ __('changed_lang.save_variant') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- FAQs Modal -->
    <div class="modal fade" id="faqModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">{{ __('changed_lang.manage_faqs') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="faqList">{{ __('changed_lang.loading_faqs') }}</div>
                    <hr>
                    <h6>{{ __('changed_lang.add_new_faq') }}</h6>
                    <form id="addFaqForm">
                        @csrf
                        <input type="hidden" id="faqProductId">
                        <div class="mb-2">
                            <input type="text" id="faqQuestion" class="form-control" placeholder="Question" required>
                        </div>
                        <div class="mb-2">
                            <textarea id="faqAnswer" class="form-control" placeholder="Answer" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-success">{{ __('changed_lang.add_faq') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const faqModal = new bootstrap.Modal(document.getElementById('faqModal'));
        const faqListDiv = document.getElementById('faqList');
        const faqProductIdInput = document.getElementById('faqProductId');

        // CSRF token for fetch
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

        // Open FAQs Modal
        document.querySelectorAll('.manage-faqs-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const productId = btn.dataset.id;
                faqProductIdInput.value = productId;
                faqListDiv.innerHTML = 'Loading FAQs...';
                faqModal.show();

                fetch(`/api/admin/products/${productId}/faqs`, {
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.faqs.length) {
                        let html = '<ul class="list-group">';
                        data.faqs.forEach(f => {
                            html += `<li class="list-group-item d-flex justify-content-between align-items-center" id="faq-${f.id}">
                                <div class="faq-content">
                                    <strong>Q:</strong> <span class="faq-question">${f.question}</span><br>
                                    <strong>A:</strong> <span class="faq-answer">${f.answer}</span>
                                </div>
                                <div class="faq-actions d-flex gap-1">
                                    <button class="btn btn-sm btn-warning edit-faq-btn" data-id="${f.id}">
                                        <i class="bi bi-pencil-square" style="font-size: 1rem; line-height: 1;"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-faq-btn" data-id="${f.id}">
                                        <i class="bi bi-trash" style="font-size: 1rem; line-height: 1;"></i>
                                    </button>
                                </div>
                            </li>`;
                        });
                        html += '</ul>';
                        faqListDiv.innerHTML = html;

                        // Delete FAQ
                        document.querySelectorAll('.delete-faq-btn').forEach(delBtn => {
                            delBtn.addEventListener('click', () => {
                                const faqId = delBtn.dataset.id;
                                fetch(`/api/admin/products/faqs/${faqId}`, {
                                    method: 'DELETE',
                                    headers: { 'X-CSRF-TOKEN': csrfToken }
                                })
                                .then(res => res.json())
                                .then(resData => {
                                    alert(resData.message);
                                    delBtn.parentElement.remove();
                                });
                            });
                        });
                    } else {
                        faqListDiv.innerHTML = 'No FAQs found.';
                    }
                })
                .catch(err => {
                    faqListDiv.innerHTML = 'Error loading FAQs.';
                    console.error(err);
                });
            });
        });

        // Add new FAQ
        document.getElementById('addFaqForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const productId = faqProductIdInput.value;
            const question = document.getElementById('faqQuestion').value;
            const answer = document.getElementById('faqAnswer').value;

            fetch(`/api/admin/products/${productId}/faqs`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ question, answer })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    document.getElementById('faqQuestion').value = '';
                    document.getElementById('faqAnswer').value = '';
                    // Refresh FAQs list
                    document.querySelector(`.manage-faqs-btn[data-id="${productId}"]`).click();
                }
            });
        });
        // Event delegation for edit buttons
        faqListDiv.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('edit-faq-btn')) {
                const editBtn = e.target;
                const faqId = editBtn.dataset.id;
                const li = document.getElementById(`faq-${faqId}`);
                const questionSpan = li.querySelector('.faq-question');
                const answerSpan = li.querySelector('.faq-answer');

                // Agar already editing ho, return
                if (editBtn.dataset.editing === 'true') return;

                editBtn.dataset.editing = 'true';

                const qVal = questionSpan.innerText;
                const aVal = answerSpan.innerText;

                questionSpan.innerHTML = `<input type="text" class="form-control form-control-sm edit-question" value="${qVal}">`;
                answerSpan.innerHTML = `<textarea class="form-control form-control-sm edit-answer">${aVal}</textarea>`;

                editBtn.innerText = 'Save';
                editBtn.classList.remove('btn-warning');
                editBtn.classList.add('btn-success');

                const saveHandler = () => {
                    const newQ = li.querySelector('.edit-question').value;
                    const newA = li.querySelector('.edit-answer').value;

                    fetch(`/api/admin/products/faqs/${faqId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ question: newQ, answer: newA })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success){
                            questionSpan.innerText = newQ;
                            answerSpan.innerText = newA;
                            editBtn.innerText = 'Edit';
                            editBtn.classList.remove('btn-success');
                            editBtn.classList.add('btn-warning');
                            editBtn.dataset.editing = 'false';
                            editBtn.removeEventListener('click', saveHandler);
                        }
                    });
                };

                // Replace listener with saveHandler
                editBtn.addEventListener('click', saveHandler);
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Toggle variant add form inside modal
        document.querySelectorAll('.toggleAddFormBtn').forEach(button => {
            button.addEventListener('click', function() {
                const form = document.querySelector(this.dataset.target);
                if (form.style.display === 'none' || form.style.display === '') {
                    form.style.display = 'block';
                    this.innerText = '− Hide Form';
                } else {
                    form.style.display = 'none';
                    this.innerText = '+ Add New Variant';
                }
            });
        });
    });
    </script>
</x-app-layout>
