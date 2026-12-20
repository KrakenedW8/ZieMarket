<!-- Modal Create Member (Bootstrap 5) -->
<div class="modal fade" id="createMemberModal" tabindex="-1" aria-labelledby="createMemberModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createMemberModalLabel">Create Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('members.store') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3 row">
            <label for="member_code" class="col-sm-3 col-form-label">Member Code</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="member_code" name="member_code" placeholder="Otomatis jika dikosongkan">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="name" class="col-sm-3 col-form-label">Name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="name" name="name" required autofocus>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="phone" class="col-sm-3 col-form-label">Phone</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="phone" name="phone">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="email" class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
              <input type="email" class="form-control" id="email" name="email">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="address" class="col-sm-3 col-form-label">Address</label>
            <div class="col-sm-9">
              <textarea class="form-control" id="address" name="address" rows="2"></textarea>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="points" class="col-sm-3 col-form-label">Points</label>
            <div class="col-sm-9">
              <input type="number" class="form-control" id="points" name="points" value="0" min="0">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Member (Bootstrap 5) -->
<div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editMemberModalLabel">Edit Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editMemberForm" method="POST" action="">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3 row">
            <label for="edit_member_code" class="col-sm-3 col-form-label">Member Code</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="edit_member_code" name="member_code" required>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit_name" class="col-sm-3 col-form-label">Name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="edit_name" name="name" required>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit_phone" class="col-sm-3 col-form-label">Phone</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="edit_phone" name="phone">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit_email" class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
              <input type="email" class="form-control" id="edit_email" name="email">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit_address" class="col-sm-3 col-form-label">Address</label>
            <div class="col-sm-9">
              <textarea class="form-control" id="edit_address" name="address" rows="2"></textarea>
            </div>
          </div>
          <div class="mb-3 row">
            <label for="edit_points" class="col-sm-3 col-form-label">Points</label>
            <div class="col-sm-9">
              <input type="number" class="form-control" id="edit_points" name="points" min="0">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
