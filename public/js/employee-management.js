let isEditMode = false;
let currentFilters = {};
let currentPage = 1;

function openAddModal() {
    isEditMode = false;
    document.getElementById("modalTitle").textContent = "Add Employee";
    document.getElementById("employeeForm").reset();
    document.getElementById("employeeId").value = "";
    document.getElementById("formMethod").value = "";
    clearErrors();
    document.getElementById("employeeModal").classList.remove("hidden");
}

function openEditModal(employee) {
    isEditMode = true;
    document.getElementById("modalTitle").textContent = "Edit Employee";
    document.getElementById("employeeId").value = employee.id;
    document.getElementById("formMethod").value = "PUT";
    document.getElementById("name").value = employee.user.name;
    document.getElementById("email").value = employee.user.email;
    document.getElementById("employee_code").value = employee.employee_code;
    document.getElementById("phone_number").value = employee.phone_number;
    document.getElementById("department_id").value = employee.department_id;
    document.getElementById("manager_id").value = employee.manager_id || "";

    let dateValue = "";
    if (typeof employee.joining_date === "string") {
        dateValue = employee.joining_date.split("T")[0].split(" ")[0];
    } else if (employee.joining_date && employee.joining_date.date) {
        dateValue = employee.joining_date.date.split(" ")[0];
    }
    document.getElementById("joining_date").value = dateValue;
    document.getElementById("address").value = employee.address;
    clearErrors();
    document.getElementById("employeeModal").classList.remove("hidden");
}

function closeModal() {
    document.getElementById("employeeModal").classList.add("hidden");
    document.getElementById("employeeForm").reset();
    clearErrors();
}

function clearErrors() {
    [
        "nameError",
        "emailError",
        "codeError",
        "phoneError",
        "deptError",
        "dateError",
        "addressError",
    ].forEach((id) => {
        document.getElementById(id).textContent = "";
    });
}

function validateForm() {
    clearErrors();
    let isValid = true;

    const name = document.getElementById("name").value.trim();
    if (!name || name.length < 2) {
        document.getElementById("nameError").textContent =
            "Name must be at least 2 characters";
        isValid = false;
    }

    const email = document.getElementById("email").value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRegex.test(email)) {
        document.getElementById("emailError").textContent =
            "Valid email is required";
        isValid = false;
    }

    const code = document.getElementById("employee_code").value.trim();
    if (!code || code.length < 2) {
        document.getElementById("codeError").textContent =
            "Employee code is required";
        isValid = false;
    }

    const phone = document.getElementById("phone_number").value.trim();
    const phoneRegex = /^[0-9+\-\s()]+$/;
    if (!phone || phone.length < 10 || !phoneRegex.test(phone)) {
        document.getElementById("phoneError").textContent =
            "Valid phone number is required (min 10 digits)";
        isValid = false;
    }

    const dept = document.getElementById("department_id").value;
    if (!dept) {
        document.getElementById("deptError").textContent =
            "Department is required";
        isValid = false;
    }

    const date = document.getElementById("joining_date").value;
    if (!date) {
        document.getElementById("dateError").textContent =
            "Joining date is required";
        isValid = false;
    }

    const address = document.getElementById("address").value.trim();
    if (!address || address.length < 5) {
        document.getElementById("addressError").textContent =
            "Address must be at least 5 characters";
        isValid = false;
    }

    return isValid;
}

function submitForm(event) {
    event.preventDefault();

    if (!validateForm()) {
        return;
    }

    const submitBtn = document.getElementById("submitBtn");
    submitBtn.disabled = true;
    submitBtn.textContent = "Saving...";

    const formData = new FormData(document.getElementById("employeeForm"));
    const employeeId = document.getElementById("employeeId").value;
    const url = isEditMode ? `/employees/${employeeId}` : "/employees";

    fetch(url, {
        method: "POST",
        body: formData,
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
            Accept: "application/json",
        },
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                closeModal();
                Swal.fire({
                    icon: "success",
                    title: "Success!",
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false,
                });
                loadEmployees();
            } else {
                if (data.errors) {
                    Object.keys(data.errors).forEach((key) => {
                        const errorElement = document.getElementById(
                            key + "Error",
                        );
                        if (errorElement) {
                            errorElement.textContent = data.errors[key][0];
                        }
                    });
                }
                Swal.fire({
                    icon: "error",
                    title: "Validation Error!",
                    text: data.message || "Please check the form for errors",
                });
            }
            submitBtn.disabled = false;
            submitBtn.textContent = "Save Employee";
        })
        .catch((error) => {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error!",
                text: "An error occurred. Please try again.",
            });
            submitBtn.disabled = false;
            submitBtn.textContent = "Save Employee";
        });
}

function deleteEmployee(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/employees/${id}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]',
                    ).content,
                    Accept: "application/json",
                },
            })
                .then((response) => response.json())
                .then((data) => {
                    Swal.fire({
                        icon: "success",
                        title: "Deleted!",
                        text: "Employee has been deleted.",
                        timer: 1500,
                        showConfirmButton: false,
                    });
                    loadEmployees();
                })
                .catch((error) => {
                    console.error("Error:", error);
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: "Failed to delete employee.",
                    });
                });
        }
    });
}

function applyFilters(page = 1) {
    currentPage = page;
    currentFilters = {
        search: document.getElementById("searchInput").value,
        department_id: document.getElementById("departmentFilter").value,
        manager_id: document.getElementById("managerFilter").value,
        date_from: window.dateFromValue || "",
        date_to: window.dateToValue || "",
        page: page,
    };

    loadEmployees();
}

function clearFilters() {
    document.getElementById("searchInput").value = "";
    document.getElementById("departmentFilter").value = "";
    document.getElementById("managerFilter").value = "";
    document.getElementById("dateRange").value = "";
    window.dateFromValue = "";
    window.dateToValue = "";
    if (window.dateRangePicker) {
        window.dateRangePicker.clear();
    }
    currentFilters = {};
    currentPage = 1;
    loadEmployees();
}

function loadEmployees() {
    const params = new URLSearchParams();

    if (currentFilters.search) params.append("search", currentFilters.search);
    if (currentFilters.department_id)
        params.append("department_id", currentFilters.department_id);
    if (currentFilters.manager_id)
        params.append("manager_id", currentFilters.manager_id);
    if (currentFilters.date_from)
        params.append("date_from", currentFilters.date_from);
    if (currentFilters.date_to)
        params.append("date_to", currentFilters.date_to);
    if (currentFilters.page) params.append("page", currentFilters.page);

    fetch(`/employees?${params.toString()}`, {
        headers: {
            "X-Requested-With": "XMLHttpRequest",
            Accept: "text/html",
        },
    })
        .then((response) => response.text())
        .then((html) => {
            const tempDiv = document.createElement("div");
            tempDiv.innerHTML = html;
            const newContainer = tempDiv.querySelector(
                "#employeeTableContainer",
            );
            const oldContainer = document.getElementById(
                "employeeTableContainer",
            );

            if (newContainer && oldContainer) {
                const rowCount =
                    newContainer.querySelectorAll("tbody tr").length;
                oldContainer.replaceWith(newContainer);
                attachPaginationListeners();
            }
        })
        .catch((error) => {
            console.error("Error loading employees:", error);
        });
}

function attachPaginationListeners() {
    document.querySelectorAll("#paginationContainer a").forEach((link) => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            const url = new URL(this.href);
            const page = url.searchParams.get("page") || 1;
            applyFilters(page);
        });
    });
}

window.addEventListener("load", function () {
    window.dateRangePicker = flatpickr("#dateRange", {
        mode: "range",
        dateFormat: "Y-m-d",
        onChange: function (selectedDates, dateStr, instance) {
            if (selectedDates.length === 2) {
                window.dateFromValue = instance.formatDate(
                    selectedDates[0],
                    "Y-m-d",
                );
                window.dateToValue = instance.formatDate(
                    selectedDates[1],
                    "Y-m-d",
                );
            }
        },
        onClose: function (selectedDates, dateStr, instance) {
            if (selectedDates.length === 2) {
                window.dateFromValue = instance.formatDate(
                    selectedDates[0],
                    "Y-m-d",
                );
                window.dateToValue = instance.formatDate(
                    selectedDates[1],
                    "Y-m-d",
                );
                applyFilters();
            } else if (selectedDates.length === 0) {
                window.dateFromValue = "";
                window.dateToValue = "";
                applyFilters();
            }
        },
    });

    const searchInput = document.getElementById("searchInput");
    const departmentFilter = document.getElementById("departmentFilter");
    const managerFilter = document.getElementById("managerFilter");
    const employeeModal = document.getElementById("employeeModal");

    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            clearTimeout(window.searchTimeout);
            window.searchTimeout = setTimeout(() => applyFilters(), 500);
        });
    }

    if (departmentFilter) {
        departmentFilter.addEventListener("change", function () {
            applyFilters();
        });
    }

    if (managerFilter) {
        managerFilter.addEventListener("change", function () {
            applyFilters();
        });
    }

    if (employeeModal) {
        employeeModal.addEventListener("click", function (e) {
            if (e.target === this) {
                closeModal();
            }
        });
    }
});
