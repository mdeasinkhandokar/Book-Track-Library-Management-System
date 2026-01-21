document.addEventListener("DOMContentLoaded", () => {
  const roleSel = document.getElementById("roleSel");
  const studentIdWrap = document.getElementById("studentIdWrap");
  if (roleSel && studentIdWrap) {
    const toggle = () => {
      studentIdWrap.style.display = roleSel.value === "student" ? "block" : "none";
    };
    roleSel.addEventListener("change", toggle);
    toggle();
  }

  const domMsg = document.getElementById("domMsg");
  if (domMsg) {
    domMsg.textContent = "Tip: Your borrow history updates here after actions.";
    domMsg.style.display = "block";
  }
});
