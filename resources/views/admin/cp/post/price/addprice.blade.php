@extends('layouts.admin')
@section('title')
    الاسعار
@endsection
@section('head')
    <style>
        label {
            display: block;
            margin-bottom: 5px;
        }

        button {
            margin-right: 5px;
        }

        #editor {
            width: 100%;
            height: 400px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            resize: vertical;
        }
    </style>
@endsection
@section('app')

    <div class="Add" id="Add">
        <div class="content">
            <div class="form_add">

                <form class="form-signin" action="{{ route('prices.store') }}" method="post">
                    @csrf
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <label class="formGroupExampleInput">المنتج</label>
                    <input type="text" oninput="showCustomer(this.value)" name="post_id">


                    <div id="txtHint"></div>

                    <hr>
                    <input name="name" type="text" placeholder="الاسم">

                    <input name="cost" type="text" placeholder="التكلفة">
                    <input name="le" type="text" placeholder=" السعر ">



                    <input type="submit" value="أضف">
                </form>

            </div>
        </div>

    </div>


    <script>
        function applyFormatting(type) {
            const editor = document.getElementById('editor');
            const header = document.getElementById('header').value;
            const fontSize = document.getElementById('fontsize').value;
            const fontColor = document.getElementById('fontcolor').value;
            const selectedText = editor.value.substring(editor.selectionStart, editor.selectionEnd);
            let replacement = '';

            switch (type) {
                case 'paragraph':
                    replacement = `<p style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</p>`;
                    break;
                case 'link':
                    const url = prompt('رجاءا أدخل الرابط:', 'http://');
                    if (url !== null && url !== '') {
                        replacement =
                            `<a href="${url}" style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</a>`;
                    }
                    break;
                case 'apply':
                    replacement =
                        `<${header} style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</${header}>`;
                    break;
                case 'emoji':
                    const emoji = document.getElementById('emojiSelect').value;
                    replacement = `${emoji}`;
                    break;
                default:
                    break;
            }

            const newText = editor.value.substring(0, editor.selectionStart) + replacement + editor.value.substring(editor
                .selectionEnd);
            editor.value = newText;
        }
    </script>

    <script>
        function showCustomer(str) {
            if (str == "") {
                document.getElementById("txtHint").innerHTML = "";
                return;
            }
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function() {
                document.getElementById("txtHint").innerHTML = this.responseText;
            }
            xhttp.open("GET", "{{ url('prices/ajax') }}/" + str);
            xhttp.send();
        }
    </script>
@endsection
