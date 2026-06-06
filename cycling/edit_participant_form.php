<!-- Update Participant Scores Form (included inside edit_participant.php context) -->
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 mb-0" style="color: #0f172a; font-weight: 600;">Update Rider Scores</h2>
                <a href="view_participants_edit_delete.php" class="btn btn-sm btn-secondary-custom">Back to List</a>
            </div>

            <form action="edit_participant.php" method="POST" class="needs-validation" novalidate>
                <!-- Hidden Participant ID -->
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                <!-- Firstname (Disabled) -->
                <div class="mb-3">
                    <label class="form-label">Participant Firstname</label>
                    <input type="text" class="form-control bg-light" name="firstname" disabled value="<?php echo htmlspecialchars($firstname); ?>">
                    <div class="form-text text-muted">First name cannot be modified.</div>
                </div>

                <!-- Surname (Disabled) -->
                <div class="mb-3">
                    <label class="form-label">Participant Surname</label>
                    <input type="text" class="form-control bg-light" name="surname" disabled value="<?php echo htmlspecialchars($surname); ?>">
                    <div class="form-text text-muted">Surname cannot be modified.</div>
                </div>

                <!-- Power Output -->
                <div class="mb-3">
                    <label for="power_output" class="form-label">Power Output (Watts)</label>
                    <input type="number" step="any" min="0" max="9999" class="form-control" id="power_output" name="power_output" placeholder="e.g. 250" value="<?php echo htmlspecialchars($power_output); ?>" required>
                    <div class="invalid-feedback">Please enter a valid non-negative number for power output.</div>
                </div>

                <!-- Distance Cycled -->
                <div class="mb-4">
                    <label for="distance_travelled" class="form-label">Distance Cycled (KM)</label>
                    <input type="number" step="any" min="0" max="9999" class="form-control" id="distance_travelled" name="distance_travelled" placeholder="e.g. 15.5" value="<?php echo htmlspecialchars($distance); ?>" required>
                    <div class="invalid-feedback">Please enter a valid non-negative number for distance.</div>
                </div>

                <!-- Submit Button -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary-custom btn-lg">Update Rider Statistics</button>
                </div>
            </form>
        </div>
    </div>
</div>