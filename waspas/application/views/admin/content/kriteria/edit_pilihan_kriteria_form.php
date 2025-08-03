<!-- Di dalam edit_master_kriteria_form.php -->
<?php echo form_open('data-kriteria/edit_master_kriteria/' . $kriteria['id_kriteria']); ?>
    <h5>Ubah Kriteria: <?php echo $kriteria['nama_kriteria']; ?></h5>

    <div class="form-group">
        <label for="kd_kriteria">Kode Kriteria</label>
        <input type="text" name="kd_kriteria" class="form-control" value="<?php echo $kriteria['kd_kriteria']; ?>" required>
    </div>
    <div class="form-group">
        <label for="nama_kriteria">Nama Kriteria</label>
        <input type="text" name="nama_kriteria" class="form-control" value="<?php echo $kriteria['nama_kriteria']; ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="<?php echo base_url('data-kriteria'); ?>" class="btn btn-secondary">Batal</a>
</form>