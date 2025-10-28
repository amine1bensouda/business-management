@extends('layouts.app')

@section('title', 'Nouveau Salaire - Business Management System')
@section('page-title', 'Nouveau Salaire')

@section('actions')
<a href="{{ route('salaries.index') }}" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-left"></i> Retour
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informations du Salaire</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('salaries.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <!-- Employee Selection -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Sélection de l'Employé</h6>
                            
                            <div class="mb-3">
                                <label for="employee_id" class="form-label">Employé <span class="text-danger">*</span></label>
                                <select class="form-select @error('employee_id') is-invalid @enderror" 
                                        id="employee_id" name="employee_id" required>
                                    <option value="">Sélectionner un employé</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" 
                                                {{ old('employee_id', request('employee_id')) == $employee->id ? 'selected' : '' }}
                                                data-salary="{{ $employee->salary }}">
                                            {{ $employee->first_name }} {{ $employee->last_name }} - {{ $employee->position }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="amount" class="form-label">Montant ( MAD) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount') }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Salaire mensuel: <span id="monthlySalary">0</span> MAD</div>
                            </div>

                            <div class="mb-3">
                                <label for="payment_date" class="form-label">Date de Paiement <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('payment_date') is-invalid @enderror" 
                                       id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                                @error('payment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Information -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Informations de Paiement</h6>
                            
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Méthode de Paiement <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" 
                                        id="payment_method" name="payment_method" required>
                                    <option value="">Sélectionner une méthode</option>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Virement bancaire</option>
                                    <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Chèque</option>
                                    <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Carte de crédit</option>
                                    <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="reference" class="form-label">Référence</label>
                                <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                                       id="reference" name="reference" value="{{ old('reference') }}" 
                                       placeholder="Numéro de transaction, chèque, etc.">
                                @error('reference')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="3" 
                                          placeholder="Notes supplémentaires...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Employee Information Display -->
                    <div class="row mt-4" id="employeeInfo" style="display: none;">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="text-primary mb-3">Informations de l'Employé Sélectionné</h6>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>Nom:</strong> <span id="employeeName">-</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Poste:</strong> <span id="employeePosition">-</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Département:</strong> <span id="employeeDepartment">-</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Salaire Mensuel:</strong> <span id="employeeSalary">-</span> MAD</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('salaries.index') }}" class="btn btn-secondary me-2">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer le Salaire
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Employee selection change
document.getElementById('employee_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const employeeInfo = document.getElementById('employeeInfo');
    
    if (this.value) {
        // Show employee info
        employeeInfo.style.display = 'block';
        
        // Update employee details
        const employeeText = selectedOption.textContent;
        const parts = employeeText.split(' - ');
        document.getElementById('employeeName').textContent = parts[0];
        document.getElementById('employeePosition').textContent = parts[1];
        document.getElementById('employeeDepartment').textContent = selectedOption.dataset.department || 'N/A';
        document.getElementById('employeeSalary').textContent = selectedOption.dataset.salary || '0';
        
        // Auto-fill amount with monthly salary
        const monthlySalary = parseFloat(selectedOption.dataset.salary) || 0;
        document.getElementById('amount').value = monthlySalary;
        document.getElementById('monthlySalary').textContent = monthlySalary.toFixed(2);
    } else {
        employeeInfo.style.display = 'none';
    }
});

// Auto-fill payment date with today's date
document.addEventListener('DOMContentLoaded', function() {
    const paymentDateInput = document.getElementById('payment_date');
    if (!paymentDateInput.value) {
        paymentDateInput.value = new Date().toISOString().split('T')[0];
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const requiredFields = ['employee_id', 'amount', 'payment_date', 'payment_method'];
    let isValid = true;
    
    requiredFields.forEach(field => {
        const input = document.getElementById(field);
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Veuillez remplir tous les champs obligatoires.');
    }
});

// Initialize if employee is pre-selected
document.addEventListener('DOMContentLoaded', function() {
    const employeeSelect = document.getElementById('employee_id');
    if (employeeSelect.value) {
        employeeSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection






