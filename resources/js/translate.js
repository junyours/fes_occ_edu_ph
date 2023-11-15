import axios from 'axios';

document.getElementById('comment-area').addEventListener('input', debounce(function () {
    var comment = this.value;

    if (comment.trim() !== '') {
        axios.post('/translate', { comment: comment })
            .then(function (response) {
                var translatedText = response.data.translation;
                document.getElementById('comment-area').value = translatedText;
            })
            .catch(function (error) {
                console.error('Translation error:', error);
            });
    }
}, 500)); // Adjust the debounce delay as needed
