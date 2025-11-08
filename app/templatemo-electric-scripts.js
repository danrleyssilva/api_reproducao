function associarDispositivo() {
  let dispositivo = document.getElementById('dispositivo').value;
  let video = document.getElementById('select_video').value;

  if (dispositivo === '' || video === '') {
    mostrarMensagem('Por favor, preencha todos os campos.', 'danger');
    return;
  }

  $.ajax({
    url: './controller/salvar_dados.php',
    method: 'POST',
    data: {
      dispositivo: dispositivo,
      video: video,
      action: 'associar',
    },
    success: function (data) {
      if (data > 0) {
        mostrarMensagem('Dispositivo associado com sucesso!', 'success');
        window.location.reload();
      } else {
        mostrarMensagem('Dispositivo não associado!', 'warning');
      }
    },
  });
}

function desassociarDispositivo(id_dispositivo, id_video) {
  $.ajax({
    url: './controller/salvar_dados.php',
    method: 'POST',
    data: {
      id_dispositivo: id_dispositivo,
      id_video: id_video,
      action: 'desassociar',
    },
    success: function (data) {
      console.log(data);

      if (data > 0) {
        mostrarMensagem('Dispositivo desassociado com sucesso!', 'success');
        window.location.reload();
        // $('#tr-' + id_dispositivo).remove();
      } else {
        mostrarMensagem('Dispositivo não desassociado!', 'warning');
      }
    },
  });
}

function mostrarMensagem(mensagem, tipo = 'success') {
  const icones = {
    success: '✅',
    danger: '❌',
    warning: '⚠️',
    info: 'ℹ️',
  };

  const toast = document.createElement('div');
  toast.className = `toast ${tipo}`;
  toast.innerHTML = `
      <span class="icon">${icones[tipo]}</span>
      <span>${mensagem}</span>
      <button class="close-btn">&times;</button>
    `;

  document.getElementById('toast-container').appendChild(toast);

  const closeBtn = toast.querySelector('.close-btn');
  closeBtn.addEventListener('click', () => fecharToast(toast));

  setTimeout(() => fecharToast(toast), 5000);
}

function fecharToast(toast) {
  toast.style.animation = 'slideOut 0.4s forwards';
  setTimeout(() => toast.remove(), 400);
}

function salvarVideo() {
  const formData = new FormData();
  const arquivo = document.getElementById('arquivo').files[0];

  if (!arquivo) {
    mostrarMensagem('Selecione um arquivo antes de enviar!', 'warning');
    return;
  }

  formData.append('arquivo', arquivo);
  formData.append('action', 'salvarVideo');

  $.ajax({
    url: './controller/salvar_dados.php',
    method: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function (response) {
      console.log('Resposta:', response);

      try {
        const data = JSON.parse(response);

        if (data.success) {
          mostrarMensagem('Vídeo enviado com sucesso!', 'success');
          window.location.reload();
        } else {
          mostrarMensagem('Falha ao enviar vídeo.', 'danger');
        }
      } catch (e) {
        console.error('Erro ao processar resposta:', e);
        mostrarMensagem('Erro inesperado.', 'danger');
      }
    },
    error: function (xhr, status, error) {
      console.error('Erro na requisição:', error);
      mostrarMensagem('Erro ao enviar o vídeo.', 'danger');
    },
  });
}

function excluir_video(id_video, video) {
  $.ajax({
    url: './controller/salvar_dados.php',
    method: 'POST',
    data: {
      id_video: id_video,
      video: video,
      action: 'excluirVideo',
    },
    success: function (data) {
      if (data > 0) {
        mostrarMensagem('Video excluido com sucesso!', 'success');
        $('#car-video-' + id_video).remove();
      } else {
        mostrarMensagem('Video excluido não associado!', 'warning');
      }
    },
  });
}

function criarDispositivo() {
  let dispositivo = $('#dispositivo').val();
  let grupo = 'GRUPOGSP';

  if (dispositivo === '' || grupo === '') {
    mostrarMensagem('Por favor, preencha todos os campos.', 'danger');
    return;
  }

  $.ajax({
    url: './controller/salvar_dados.php',
    method: 'POST',
    data: {
      dispositivo: dispositivo,
      grupo: grupo,
      action: 'salvarDispositivo',
    },
    success: function (data) {
      if (data > 0) {
        mostrarMensagem('Dispositivo criado com sucesso!', 'success');
        window.location.reload();
      } else {
        mostrarMensagem('Dispositivo não criado!', 'warning');
      }
    },
  });
}

function deletarDispositivo(id_dispositivo) {
  $.ajax({
    url: './controller/salvar_dados.php',
    method: 'POST',
    data: {
      id_dispositivo: id_dispositivo,
      action: 'excluir_dispositivo',
    },
    success: function (data) {
      if (data > 0) {
        mostrarMensagem('Dispositivo excluído com sucesso!', 'success');
        $('#tr_disposivo-' + id_dispositivo).remove();
      } else {
        mostrarMensagem('Dispositivo não excluído!', 'warning');
      }
    },
  });
}
