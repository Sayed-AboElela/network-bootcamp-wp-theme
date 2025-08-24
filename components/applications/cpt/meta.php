<?php

$applications_meta = new_cmb2_box(array(
    'id' => 'applications_meta',
    'title' => 'تفاصيل تقديم الكورس',
    'object_types' => array('applications'),
    'option_key' => 'applications_option_key'
));
$applications_meta->add_field( array(
    'name' => 'اﻻﺳﻢ اﻟﺮﺑﺎﻋﻲ اﻟﻜﺎﻣﻞ',
    'id' => 'name',
    'type' => 'text',
));
$applications_meta->add_field(array(
    'name' => 'اﻟﺒﺮﻳﺪ اﻻﻟﻜﺘﺮوﻧﻲ',
    'id' => 'email',
    'type' => 'text_email',
));

$applications_meta->add_field(array(
    'name' => 'اﻟﻤﺆﻫﻞ اﻟﻌﻠﻤﻲ',
    'id' => 'education',
    'type' => 'text',
));

$applications_meta->add_field(array(
    'name' => 'رﻗﻢ اﻟﺠﻮال',
    'id' => 'phone',
    'type' => 'text',
    'attributes' => array(
        'type' => 'number',
    ),
));

$applications_meta->add_field(array(
    'name' => 'ﺣﻀﻮر اﻟﺪورة',
    'id' => 'mode',
    'type' => 'select',
    'options' => array(
        'اوﻧﻼﻳﻦ (ﻋﻦ ﺑﻌﺪ)' => 'اوﻧﻼﻳﻦ (ﻋﻦ ﺑﻌﺪ)',
        'حضوري' => 'حضوري',
    ),
));

$applications_meta->add_field(array(
    'name' => 'ﻣﻮﻋﺪ الدورة',
    'id' => 'time',
    'type' => 'select',
    'options' => array(
        'من 03:00pm إلى 06:00pm' => 'من 03:00pm إلى 06:00pm',
        'من 07:00pm إلى 10:00pm' => 'من 07:00pm إلى 10:00pm',
    ),
));
