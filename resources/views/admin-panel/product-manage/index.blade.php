<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <div class="col-12">
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0">Products List</h6>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.product.create') }}" class="btn btn-dark btn-sm">Add More</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Categories</th>
                                <th class="text-center">Manages</th>
                                <th class="text-center">Action</th>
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
                                         <a href="{{ route('admin.variants.index', $product->id) }}" 
                                        class="btn btn-sm btn-secondary w-50">
                                            Variants
                                        </a>
                                        <a href="{{ route('admin.faqs.index', $product->id) }}" 
                                        class="btn btn-sm btn-secondary w-50">
                                            FAQs
                                        </a>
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
                                    <td colspan="5" class="text-center text-muted py-4">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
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
