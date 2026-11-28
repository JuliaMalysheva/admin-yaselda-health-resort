<div class="show-doctorCard">
    <div class="doctor-photo-show" style="background-image: url('{SITE}/sanat-images/doctors/{DOCTOR_IMAGE}');"></div>
    <div>
        <div style="margin-bottom: 20px;">
            <p class="font-unbounded-regular font-size12" style="color: rgba(62, 74, 86, 0.5)">ФИО</p>
            <p class="color-dark font-unbounded-regular font-size18">{DOCTOR_FIO}</p>
        </div>
        <div style="margin-bottom: 20px;">
            <p class="font-unbounded-regular font-size12" style="color: rgba(62, 74, 86, 0.5)">Специальность</p>
            <p class="color-dark font-unbounded-regular font-size18">{DOCTOR_SPEC}</p>
        </div>
        <div style="margin-bottom: 20px;">
            <p class="font-unbounded-regular font-size12" style="color: rgba(62, 74, 86, 0.5)">Порядковый номер</p>
            <p class="color-dark font-unbounded-regular font-size18">{DOCTOR_POSITION}</p>
        </div>
        <div style="margin-bottom: 20px;">
            <p class="font-unbounded-regular font-size12" style="color: rgba(62, 74, 86, 0.5)">Видимость</p>
            <p class="color-dark font-unbounded-regular font-size18">{DOCTOR_VISIBLE}</p>
        </div>
        <div style="align-content: end;">
            <button class="action-btn edit" onclick="window.location.href='/templates/mainPage.php?edit_doctor={DOCTOR_ID}'">
                <img src="{SITE}/sanat-images/adminPanel-editIcon.svg">
            </button>
            <button class="action-btn delete" onclick="if(confirm('Удалить карточку врача?')) window.location.href='/includes/delete-doctorCard.php?id={DOCTOR_ID}'">
                <img src="{SITE}/sanat-images/adminPanel-deleteIcon.svg">
            </button>
        </div>
    </div>
</div>