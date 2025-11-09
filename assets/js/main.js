$(function(){
  function calcIdadeFrom(dateStr){
    if(!dateStr) return '';
    const today = new Date();
    const birth = new Date(dateStr);
    let age = today.getFullYear() - birth.getFullYear();
    const m = today.getMonth() - birth.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
    return age;
  }

  $('#nasc').on('change', function(){
    $('#idade').val(calcIdadeFrom(this.value));
  });

  $('#addExp').on('click', function(){
    const html = `<div class="experiencia mb-2 row g-2">
      <div class="col-md-4"><input name="exp_empresa[]" placeholder="Empresa" class="form-control"></div>
      <div class="col-md-4"><input name="exp_cargo[]" placeholder="Cargo" class="form-control"></div>
      <div class="col-md-3"><input name="exp_periodo[]" placeholder="Período" class="form-control"></div>
      <div class="col-md-1 d-flex align-items-center"><button type="button" class="btn btn-danger btn-sm remove-exp">-</button></div>
    </div>`;
    $('#experiencias').append(html);
  });

  $(document).on('click', '.remove-exp', function(){
    $(this).closest('.experiencia').remove();
  });

  $('#addCurso').on('click', function(){
    const html = `<div class="curso mb-2 row g-2">
      <div class="col-md-8"><input name="curso_nome[]" placeholder="Curso / Formação" class="form-control"></div>
      <div class="col-md-4"><input name="curso_instituicao[]" placeholder="Instituição / Ano" class="form-control"></div>
    </div>`;
    $('#cursos').append(html);
  });
});