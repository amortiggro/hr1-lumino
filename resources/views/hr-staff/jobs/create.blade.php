@extends('layouts.hr-staff')

@section('title', 'Create Job Posting')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Create Job Posting</h2>
            <p class="text-muted mb-0">Add a new job position</p>
        </div>
        <a href="{{ route('hr-staff.jobs.index') }}" class="btn btn-secondary">
            <i class="fe fe-arrow-left mr-1"></i>Back to Jobs
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Job Details</h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('hr-staff.jobs.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="position">Position Title</label>
                            <input type="text" class="form-control" id="position" name="position" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="department">Job Category</label>
                            <select class="form-control" id="department" name="department" required>
                                <option value="">Select a job category</option>

                                <!-- E-commerce Jobs -->
                                <optgroup label="E-commerce & Digital">
                                    <option value="E-commerce Manager">E-commerce Manager</option>
                                    <option value="E-commerce Specialist">E-commerce Specialist</option>
                                    <option value="E-commerce Developer">E-commerce Developer</option>
                                    <option value="E-commerce Analyst">E-commerce Analyst</option>
                                    <option value="E-commerce Marketing Manager">E-commerce Marketing Manager</option>
                                    <option value="E-commerce Operations">E-commerce Operations</option>
                                    <option value="E-commerce Customer Service">E-commerce Customer Service</option>
                                    <option value="E-commerce Content Manager">E-commerce Content Manager</option>
                                    <option value="E-commerce Product Manager">E-commerce Product Manager</option>
                                    <option value="E-commerce Sales Representative">E-commerce Sales Representative</option>
                                </optgroup>

                                <!-- Technology & IT -->
                                <optgroup label="Technology & IT">
                                    <option value="Software Developer">Software Developer</option>
                                    <option value="Web Developer">Web Developer</option>
                                    <option value="Frontend Developer">Frontend Developer</option>
                                    <option value="Backend Developer">Backend Developer</option>
                                    <option value="Full Stack Developer">Full Stack Developer</option>
                                    <option value="DevOps Engineer">DevOps Engineer</option>
                                    <option value="Data Scientist">Data Scientist</option>
                                    <option value="Data Analyst">Data Analyst</option>
                                    <option value="IT Support Specialist">IT Support Specialist</option>
                                    <option value="System Administrator">System Administrator</option>
                                    <option value="Network Engineer">Network Engineer</option>
                                    <option value="Cybersecurity Specialist">Cybersecurity Specialist</option>
                                </optgroup>

                                <!-- Marketing & Sales -->
                                <optgroup label="Marketing & Sales">
                                    <option value="Digital Marketing Manager">Digital Marketing Manager</option>
                                    <option value="Social Media Manager">Social Media Manager</option>
                                    <option value="Content Marketing Specialist">Content Marketing Specialist</option>
                                    <option value="SEO Specialist">SEO Specialist</option>
                                    <option value="PPC Specialist">PPC Specialist</option>
                                    <option value="Marketing Analyst">Marketing Analyst</option>
                                    <option value="Sales Representative">Sales Representative</option>
                                    <option value="Sales Manager">Sales Manager</option>
                                    <option value="Business Development">Business Development</option>
                                    <option value="Account Manager">Account Manager</option>
                                </optgroup>

                                <!-- Operations & Management -->
                                <optgroup label="Operations & Management">
                                    <option value="Operations Manager">Operations Manager</option>
                                    <option value="Project Manager">Project Manager</option>
                                    <option value="Product Manager">Product Manager</option>
                                    <option value="Business Analyst">Business Analyst</option>
                                    <option value="Process Improvement Specialist">Process Improvement Specialist</option>
                                    <option value="Quality Assurance">Quality Assurance</option>
                                    <option value="Supply Chain Manager">Supply Chain Manager</option>
                                    <option value="Logistics Coordinator">Logistics Coordinator</option>
                                </optgroup>

                                <!-- Customer Service & Support -->
                                <optgroup label="Customer Service & Support">
                                    <option value="Customer Service Representative">Customer Service Representative</option>
                                    <option value="Customer Success Manager">Customer Success Manager</option>
                                    <option value="Technical Support Specialist">Technical Support Specialist</option>
                                    <option value="Help Desk Support">Help Desk Support</option>
                                    <option value="Customer Experience Manager">Customer Experience Manager</option>
                                </optgroup>

                                <!-- Finance & Accounting -->
                                <optgroup label="Finance & Accounting">
                                    <option value="Accountant">Accountant</option>
                                    <option value="Financial Analyst">Financial Analyst</option>
                                    <option value="Bookkeeper">Bookkeeper</option>
                                    <option value="Payroll Specialist">Payroll Specialist</option>
                                    <option value="Budget Analyst">Budget Analyst</option>
                                </optgroup>

                                <!-- Human Resources -->
                                <optgroup label="Human Resources">
                                    <option value="HR Manager">HR Manager</option>
                                    <option value="HR Specialist">HR Specialist</option>
                                    <option value="Recruiter">Recruiter</option>
                                    <option value="Talent Acquisition Specialist">Talent Acquisition Specialist</option>
                                    <option value="Training Coordinator">Training Coordinator</option>
                                </optgroup>

                                <!-- Creative & Design -->
                                <optgroup label="Creative & Design">
                                    <option value="Graphic Designer">Graphic Designer</option>
                                    <option value="UI/UX Designer">UI/UX Designer</option>
                                    <option value="Web Designer">Web Designer</option>
                                    <option value="Content Creator">Content Creator</option>
                                    <option value="Video Editor">Video Editor</option>
                                    <option value="Photographer">Photographer</option>
                                </optgroup>

                                <!-- Other -->
                                <optgroup label="Other">
                                    <option value="Administrative Assistant">Administrative Assistant</option>
                                    <option value="Executive Assistant">Executive Assistant</option>
                                    <option value="Office Manager">Office Manager</option>
                                    <option value="Legal Assistant">Legal Assistant</option>
                                    <option value="Research Analyst">Research Analyst</option>
                                    <option value="Other">Other (Please specify)</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Job Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label for="responsibilities">Key Responsibilities</label>
                    <textarea class="form-control" id="responsibilities" name="responsibilities" rows="3"
                        placeholder="List the main responsibilities and duties for this position"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="requirements">Requirements</label>
                            <textarea class="form-control" id="requirements" name="requirements" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Required Skills</label>
                                    <div class="skills-checklist"
                                        style="max-height: 200px; overflow-y: auto; border: 1px solid #495057; border-radius: 0.375rem; padding: 10px; background: #343a40;">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="JavaScript" id="req_js">
                                                    <label class="form-check-label" for="req_js"
                                                        style="color: #e2e8f0;">JavaScript</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="React" id="req_react">
                                                    <label class="form-check-label" for="req_react"
                                                        style="color: #e2e8f0;">React</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="Node.js" id="req_node">
                                                    <label class="form-check-label" for="req_node"
                                                        style="color: #e2e8f0;">Node.js</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="SQL" id="req_sql">
                                                    <label class="form-check-label" for="req_sql"
                                                        style="color: #e2e8f0;">SQL</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="Git" id="req_git">
                                                    <label class="form-check-label" for="req_git"
                                                        style="color: #e2e8f0;">Git</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="HTML/CSS" id="req_html">
                                                    <label class="form-check-label" for="req_html"
                                                        style="color: #e2e8f0;">HTML/CSS</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="Python" id="req_python">
                                                    <label class="form-check-label" for="req_python"
                                                        style="color: #e2e8f0;">Python</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="Java" id="req_java">
                                                    <label class="form-check-label" for="req_java"
                                                        style="color: #e2e8f0;">Java</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="PHP" id="req_php">
                                                    <label class="form-check-label" for="req_php"
                                                        style="color: #e2e8f0;">PHP</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="Angular" id="req_angular">
                                                    <label class="form-check-label" for="req_angular"
                                                        style="color: #e2e8f0;">Angular</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="Vue.js" id="req_vue">
                                                    <label class="form-check-label" for="req_vue"
                                                        style="color: #e2e8f0;">Vue.js</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="MongoDB" id="req_mongo">
                                                    <label class="form-check-label" for="req_mongo"
                                                        style="color: #e2e8f0;">MongoDB</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="MySQL" id="req_mysql">
                                                    <label class="form-check-label" for="req_mysql"
                                                        style="color: #e2e8f0;">MySQL</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="PostgreSQL" id="req_postgres">
                                                    <label class="form-check-label" for="req_postgres"
                                                        style="color: #e2e8f0;">PostgreSQL</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="Docker" id="req_docker">
                                                    <label class="form-check-label" for="req_docker"
                                                        style="color: #e2e8f0;">Docker</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="required_skills[]"
                                                        value="AWS" id="req_aws">
                                                    <label class="form-check-label" for="req_aws"
                                                        style="color: #e2e8f0;">AWS</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <input type="text" class="form-control form-control-sm"
                                                name="required_skills_custom" placeholder="Add custom required skill..."
                                                style="background: #495057; border: 1px solid #6c757d; color: #e2e8f0;">
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">Select essential technical skills and
                                        competencies</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Preferred Skills</label>
                                    <div class="skills-checklist"
                                        style="max-height: 200px; overflow-y: auto; border: 1px solid #495057; border-radius: 0.375rem; padding: 10px; background: #343a40;">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="TypeScript" id="pref_ts">
                                                    <label class="form-check-label" for="pref_ts"
                                                        style="color: #e2e8f0;">TypeScript</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Kubernetes" id="pref_k8s">
                                                    <label class="form-check-label" for="pref_k8s"
                                                        style="color: #e2e8f0;">Kubernetes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Redis" id="pref_redis">
                                                    <label class="form-check-label" for="pref_redis"
                                                        style="color: #e2e8f0;">Redis</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="GraphQL" id="pref_graphql">
                                                    <label class="form-check-label" for="pref_graphql"
                                                        style="color: #e2e8f0;">GraphQL</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Agile" id="pref_agile">
                                                    <label class="form-check-label" for="pref_agile"
                                                        style="color: #e2e8f0;">Agile/Scrum</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="CI/CD" id="pref_cicd">
                                                    <label class="form-check-label" for="pref_cicd"
                                                        style="color: #e2e8f0;">CI/CD</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Microservices" id="pref_micro">
                                                    <label class="form-check-label" for="pref_micro"
                                                        style="color: #e2e8f0;">Microservices</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Machine Learning" id="pref_ml">
                                                    <label class="form-check-label" for="pref_ml"
                                                        style="color: #e2e8f0;">Machine Learning</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Blockchain" id="pref_blockchain">
                                                    <label class="form-check-label" for="pref_blockchain"
                                                        style="color: #e2e8f0;">Blockchain</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="DevOps" id="pref_devops">
                                                    <label class="form-check-label" for="pref_devops"
                                                        style="color: #e2e8f0;">DevOps</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Serverless" id="pref_serverless">
                                                    <label class="form-check-label" for="pref_serverless"
                                                        style="color: #e2e8f0;">Serverless</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Mobile Development"
                                                        id="pref_mobile">
                                                    <label class="form-check-label" for="pref_mobile"
                                                        style="color: #e2e8f0;">Mobile
                                                        Development</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="UI/UX Design" id="pref_uiux">
                                                    <label class="form-check-label" for="pref_uiux"
                                                        style="color: #e2e8f0;">UI/UX Design</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Data Analysis" id="pref_data">
                                                    <label class="form-check-label" for="pref_data"
                                                        style="color: #e2e8f0;">Data Analysis</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Testing" id="pref_testing">
                                                    <label class="form-check-label" for="pref_testing"
                                                        style="color: #e2e8f0;">Testing (Unit,
                                                        Integration)</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="preferred_skills[]" value="Security" id="pref_security">
                                                    <label class="form-check-label" for="pref_security"
                                                        style="color: #e2e8f0;">Security</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <input type="text" class="form-control form-control-sm"
                                                name="preferred_skills_custom" placeholder="Add custom preferred skill..."
                                                style="background: #495057; border: 1px solid #6c757d; color: #e2e8f0;">
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">Select additional skills that would be
                                        beneficial</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="benefits">Benefits & Perks</label>
                            <textarea class="form-control" id="benefits" name="benefits" rows="3"
                                placeholder="e.g., Health insurance, 401k, flexible hours, remote work options"></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="min_salary">Minimum Salary</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input type="number" class="form-control" id="min_salary" name="min_salary" min="0"
                                    step="1000" placeholder="50000">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="max_salary">Maximum Salary</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input type="number" class="form-control" id="max_salary" name="max_salary" min="0"
                                    step="1000" placeholder="70000">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="application_deadline">Application Deadline</label>
                            <input type="date" class="form-control" id="application_deadline" name="application_deadline">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="employment_type">Employment Type</label>
                            <select class="form-control" id="employment_type" name="employment_type" required>
                                <option value="">Select employment type</option>
                                <option value="Full-time">Full-time</option>
                                <option value="Part-time">Part-time</option>
                                <option value="Contract">Contract</option>
                                <option value="Temporary">Temporary</option>
                                <option value="Internship">Internship</option>
                                <option value="Freelance">Freelance</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="experience_level">Experience Level</label>
                            <select class="form-control" id="experience_level" name="experience_level" required>
                                <option value="">Select experience level</option>
                                <option value="Entry Level">Entry Level</option>
                                <option value="Junior">Junior (1-3 years)</option>
                                <option value="Mid Level">Mid Level (3-5 years)</option>
                                <option value="Senior">Senior (5-8 years)</option>
                                <option value="Lead">Lead (8-10 years)</option>
                                <option value="Manager">Manager (10+ years)</option>
                                <option value="Director">Director (15+ years)</option>
                                <option value="Executive">Executive (20+ years)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="headcount">Number of Positions</label>
                            <input type="number" class="form-control" id="headcount" name="headcount" min="1" max="100"
                                value="1" required>
                            <small class="form-text text-muted">How many people are needed for this position</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" class="form-control" id="location" name="location"
                                placeholder="e.g., New York, NY or Remote" required>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fe fe-save mr-1"></i>Create Job Posting
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection