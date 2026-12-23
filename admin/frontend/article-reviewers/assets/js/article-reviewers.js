function editReviewer(id, name, institution, type, email, pdf_file) {
    // Show edit form and populate with data
    document.getElementById('editForm').style.display = 'block';
    document.getElementById('edit_reviewer_id').value = id;
    document.getElementById('edit_reviewer_name').value = name;
    document.getElementById('edit_reviewer_institution').value = institution;
    document.getElementById('edit_reviewer_type').value = type;
    document.getElementById('edit_reviewer_email').value = email;
    document.getElementById('edit_reviewer_pdf').value = pdf_file;
    
    // Scroll to edit form
    document.getElementById('editForm').scrollIntoView({ behavior: 'smooth' });
}
