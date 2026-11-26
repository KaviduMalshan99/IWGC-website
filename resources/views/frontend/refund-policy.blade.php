@extends ('frontend.master')

@section('title', 'Refund Policy | Imperial Wisdom Graduate Campus (IWGC)')
@section('meta_description', 'Refund Policy of Imperial Wisdom Graduate Campus (IWGC) covering cancellations, refunds after commencement, exceptional circumstances and the refund application procedure.')

@section('content')

<style>
    .refund-policy h2.title {
        margin-top: 30px;
        margin-bottom: 12px;
    }

    .refund-policy .policy-list {
        list-style: disc;
        padding-left: 22px;
        margin: 0 0 16px;
    }

    .refund-policy .policy-list li {
        font-size: 16px;
        line-height: 1.7;
        margin-bottom: 8px;
        text-align: justify;
    }

    .refund-policy .policy-list li strong {
        color: #1b2954;
    }

    .refund-policy a.policy-link {
        color: #ba1e1e;
        word-break: break-word;
    }

    .refund-policy a.policy-link:hover {
        text-decoration: underline;
    }

    .refund-contact-card {
        margin-top: 40px;
        background-color: #F6F8FA;
        border-left: 5px solid #1b2954;
        border-radius: 12px;
        padding: 30px;
    }

    .refund-contact-card .card-heading {
        color: #1b2954;
        font-weight: 700;
        font-size: 20px;
        margin-bottom: 10px;
    }

    .refund-contact-card p {
        margin-bottom: 6px;
        font-size: 16px;
    }

    /* Mobile Responsive Styling */
    @media (max-width: 768px) {
        .partner-breadcrumb {
            background-size: cover !important;
            background-position: center !important;
            height: 25vh !important;
        }

        .refund-policy h1.title {
            font-size: 26px !important;
        }

        .refund-policy h2.title {
            font-size: 20px !important;
            margin-top: 22px;
        }

        .refund-policy p.disc,
        .refund-policy .policy-list li {
            font-size: 15px !important;
            text-align: justify;
            text-justify: inter-word;
            word-break: break-word;
            hyphens: auto;
        }

        .refund-contact-card {
            padding: 20px;
        }

        .refund-contact-card p {
            font-size: 15px;
        }
    }
</style>

<!-- Banner Section -->
<div class="partner-breadcrumb" style="background-image: url('{{ asset('frontend/assets/new/Terms And Conditions.webp') }}'); background-size: cover; background-position: top;  height: 300px;position: relative;">
</div>

<!-- Title -->
<div class="container mt-5 refund-policy">
    <div class="row text-center mb-5">
        <h1 class="title h2 rts-text-anime-style-1">IWGC – Refund Policy</h1>
        <p class="bg-content">Imperial Wisdom Graduate Campus (IWGC)</p>
    </div>
    <div class="row g-4 mb-5">
        <div class="col-lg-10 mx-auto">
            <div class="single-project-info-wrapper-inner">
                <div class="inner-content">
                    <div class="top">

                        <h2 class="title h3">1. General Policy</h2>
                        <p class="disc" style="text-align:justify">
                            All payments made to Imperial Wisdom Graduate Campus (IWGC) are subject to this Refund Policy. Students are advised to carefully review programme details, fees, admission requirements and study commitments before registering.
                        </p>

                        <h2 class="title h3">2. Cancellation Before Commencement</h2>
                        <p class="disc" style="text-align:justify">
                            Students who wish to withdraw from a programme before its commencement must submit a written refund request at least 7 calendar days before the scheduled commencement date.
                        </p>
                        <ul class="policy-list">
                            <li>Approved requests may qualify for a refund, subject to applicable administrative charges.</li>
                            <li>Registration fees are non-refundable.</li>
                            <li>Any fees already paid to external universities, awarding bodies or other third-party institutions are non-refundable.</li>
                        </ul>

                        <h2 class="title h3">3. Refunds After Commencement</h2>
                        <p class="disc" style="text-align:justify">
                            As a general rule, no refunds will be granted once a student has commenced their programme of study, regardless of whether the student subsequently withdraws, discontinues studies or fails to participate in academic activities.
                        </p>
                        <p class="disc" style="text-align:justify">
                            Commencement includes attending an induction, lecture, workshop or other academic activity, or accessing online learning materials or the Learning Management System (LMS), whichever occurs first.
                        </p>

                        <h2 class="title h3">4. Exceptional Circumstances</h2>
                        <p class="disc" style="text-align:justify">
                            IWGC may consider refund requests under the following exceptional circumstances:
                        </p>
                        <ul class="policy-list">
                            <li><strong>Medical Reasons:</strong> Serious medical conditions that prevent a student from continuing their studies, supported by a valid medical certificate issued by a registered medical practitioner.</li>
                            <li><strong>Programme Cancellation:</strong> If IWGC cancels a programme or is unable to deliver the programme as advertised.</li>
                            <li><strong>Programme Postponement or Significant Changes:</strong> If a programme is postponed or undergoes significant changes that are unacceptable to the student.</li>
                            <li><strong>Other Exceptional Circumstances:</strong> Verifiable circumstances may be considered at the discretion of IWGC Management.</li>
                        </ul>
                        <p class="disc" style="text-align:justify">
                            Any approved refund will be determined on a case-by-case basis, taking into consideration the circumstances, programme progress, administrative costs and payments already made to external institutions.
                        </p>

                        <h2 class="title h3">5. Non-Refundable Payments</h2>
                        <p class="disc" style="text-align:justify">
                            The following payments are non-refundable:
                        </p>
                        <ul class="policy-list">
                            <li>Registration and application fees.</li>
                            <li>Fees paid to universities, awarding bodies or other external institutions.</li>
                            <li>Examination, assessment, certification and other third-party charges already incurred or paid.</li>
                            <li>Any other fees clearly identified as non-refundable at the time of enrolment.</li>
                        </ul>

                        <h2 class="title h3">6. Refund Application Procedure</h2>
                        <p class="disc" style="text-align:justify">
                            All refund requests must be submitted in writing to IWGC through <a class="policy-link" href="mailto:info@iwgc.lk">info@iwgc.lk</a> or <a class="policy-link" href="mailto:admissions@iwgc.lk">admissions@iwgc.lk</a>.
                        </p>
                        <p class="disc" style="text-align:justify">
                            The request must include the student's full name, programme, payment details, reason for requesting a refund and relevant supporting documents.
                        </p>
                        <p class="disc" style="text-align:justify">
                            IWGC Management will review the request and communicate its decision to the student in writing.
                        </p>

                        <h2 class="title h3">7. Refund Processing</h2>
                        <p class="disc" style="text-align:justify">
                            Where a refund is approved, the payment will normally be processed within 30 working days of approval. Any applicable administrative charges, bank charges or non-refundable third-party payments will be deducted from the approved refund amount.
                        </p>

                        <h2 class="title h3">8. Final Decision</h2>
                        <p class="disc" style="text-align:justify">
                            All refund requests will be assessed in accordance with this policy. The decision of IWGC Management shall be final, subject to applicable laws and regulations.
                        </p>

                        <!-- Contact Card -->
                        <div class="refund-contact-card">
                            <p class="card-heading">For refund enquiries:</p>
                            <p><strong>Imperial Wisdom Graduate Campus (IWGC)</strong></p>
                            <p>Email: <a class="policy-link" href="mailto:info@iwgc.lk">info@iwgc.lk</a> / <a class="policy-link" href="mailto:admissions@iwgc.lk">admissions@iwgc.lk</a></p>
                            <p>Telephone: <a class="policy-link" href="tel:+94766888184">+94 76 688 8184</a></p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
