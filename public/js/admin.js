function acc(btn) {
  const status = btn.parentElement.previousElementSibling.firstElementChild;
  status.textContent = "Disetujui";
  status.className = "status approved";
}

function reject(btn) {
  const status = btn.parentElement.previousElementSibling.firstElementChild;
  status.textContent = "Ditolak";
  status.className = "status rejected";
}
