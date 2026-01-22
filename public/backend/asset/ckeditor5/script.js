ClassicEditor.create(document.querySelector(".editor-des"), {
  // Editor configuration.
})
  .then((editor) => {
    window.editor = editor;
  })
  .catch(handleSampleError);

ClassicEditor.create(document.querySelector(".editor-content"), {
  // Editor configuration.
})
  .then((editor) => {
    window.editor = editor;
  })
  .catch(handleSampleError);

function handleSampleError(error) {
  const issueUrl = "https://github.com/ckeditor/ckeditor5/issues";

  const message = [
    "Oops, something went wrong!",
    `Please, report the following error on ${issueUrl} with the build id "ewva5gw6ullo-lecehf4omd0y" and the error stack trace:`,
  ].join("\n");

  console.error(message);
  console.error(error);
}
