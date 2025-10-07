function printStruk() {
  var strukContent = document.getElementById("strukContent").innerHTML;

  var printFrame = document.createElement("iframe");
  printFrame.style.display = "none";
  document.body.appendChild(printFrame);
  printFrame.contentDocument.write(strukContent);
  printFrame.contentWindow.print();
  document.body.removeChild(printFrame);
}
