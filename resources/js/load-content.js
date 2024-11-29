document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('postModal')
    if (modal) {
        const loadImageButton = document.getElementById('load-image')
        const loadFileButton = document.getElementById('load-file')
        const imageInput = document.getElementById('image-input')
        const fileInput = document.getElementById('file-input')
        const uploadedFilesContainer = document.getElementById('uploaded-files')

        // Cấu hình validate
        const validationConfig = {
            image: {
                allowedTypes: [
                    'image/jpeg',
                    'image/png',
                    'image/gif',
                    'image/webp'
                ],
                maxSizeMB: 2,
                maxFiles: 1
            },
            file: {
                allowedTypes: [
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'text/plain',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                ],
                maxSizeMB: 10,
                maxFiles: 1
            }
        }

        // Hàm validate
        function validateFiles (files, config) {
            const errors = []

            // Kiểm tra số lượng file
            if (files.length > config.maxFiles) {
                errors.push(`Tối đa ${config.maxFiles} file được phép.`)
            }

            // Validate từng file
            for (let file of files) {
                // Kiểm tra loại file
                if (!config.allowedTypes.includes(file.type)) {
                    errors.push(
                        `Loại file không hợp lệ: ${
                            file.name
                        }. Các loại được phép: ${config.allowedTypes.join(
                            ', '
                        )}`
                    )
                }

                // Kiểm tra kích thước file
                const fileSizeMB = file.size / (1024 * 1024)
                if (fileSizeMB > config.maxSizeMB) {
                    errors.push(
                        `File ${file.name} vượt quá kích thước tối đa ${config.maxSizeMB}MB.`
                    )
                }
            }

            return errors
        }

        // Hiển thị thông báo lỗi
        function displayErrors (errors) {
            const errorContainer = document.getElementById('error-container')
            errorContainer.innerHTML = ''

            errors.forEach(error => {
                const errorElement = document.createElement('div')
                errorElement.classList.add('text-red-500', 'text-sm', 'mt-1')
                errorElement.textContent = error
                errorContainer.appendChild(errorElement)
            })
        }

        // Xử lý nút load image
        loadImageButton.addEventListener('click', function () {
            // Reset lỗi trước đó
            displayErrors([])
            imageInput.value = '' // Xóa lựa chọn trước đó
            imageInput.click()
        })

        // Xử lý nút load file
        loadFileButton.addEventListener('click', function () {
            // Reset lỗi trước đó
            displayErrors([])
            fileInput.value = '' // Xóa lựa chọn trước đó
            fileInput.click()
        })

        // Xử lý upload file
        function handleFileUpload (event, isImage) {
            const files = event.target.files
            const config = isImage
                ? validationConfig.image
                : validationConfig.file

            // Validate file
            const validationErrors = validateFiles(files, config)

            // Hiển thị lỗi nếu có
            if (validationErrors.length > 0) {
                displayErrors(validationErrors)
                return
            }

            // Xóa lỗi trước đó
            displayErrors([])

            // Xử lý file hợp lệ
            for (let i = 0; i < files.length; i++) {
                const file = files[i]
                const fileElement = document.createElement('div')
                fileElement.classList.add(
                    'flex',
                    'items-center',
                    'justify-between',
                    'mt-2',
                    'p-2',
                    'border',
                    'border-gray-300',
                    'rounded-lg',
                    'bg-white',
                    'shadow-sm'
                )
                fileElement.innerHTML = `
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m-6 6V4a2 2 0 012-2h6a2 2 0 012 2v16a2 2 0 01-2 2H7a2 2 0 01-2-2V8a2 2 0 012-2h4" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 truncate">${
                            file.name
                        }</p>
                        <p class="text-sm text-gray-500 truncate">${(
                            file.size / 1024
                        ).toFixed(2)} KB</p>
                    </div>
                </div>
                <div class="ml-4 flex-shrink-0">
                    <button type="button" class="remove-file text-red-500 hover:text-red-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            `
                uploadedFilesContainer.appendChild(fileElement)

                fileElement
                    .querySelector('.remove-file')
                    .addEventListener('click', function () {
                        fileElement.remove()
                    })
            }
        }

        // Thêm sự kiện với loại file cụ thể
        imageInput.addEventListener('change', e => handleFileUpload(e, true))
        fileInput.addEventListener('change', e => handleFileUpload(e, false))
    }
})
