<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Site_controller extends CI_controller {
	public function __construct(){  
		parent::__construct(); 
		$this->load->helper("url");
		$this->load->library(array("form_validation","session"));
		$this->load->model(array('User_model'));
	} 
	public function index() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur';
		$rows['menu'] = array('name' => 'home');
		$rows['news_and_updates'] = $this->User_model->get_news_and_updates();
		$this->load->view('front/index', $rows);
	}
	public function aboutUs() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - About Us';
		$rows['menu'] = array('name' => 'about-us');
		$this->load->view('front/about-us/about-us', $rows);
	}
	public function theAiimsNagpurLogo() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - About Us';
		$rows['menu'] = array('name' => 'the-aiims-nagpur-logo');
		$this->load->view('front/about-us/the-aiims-nagpur-logo', $rows);
	}
	public function missionStatement() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Mission Statement';
		$rows['menu'] = array('name' => 'mission-statement');
		$this->load->view('front/about-us/mission-statement', $rows);
	}
	public function visionDocument() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Vision Document';
		$rows['menu'] = array('name' => 'vision-document');
		$this->load->view('front/about-us/vision-document', $rows);
	}
	public function knowYourExecutiveDirector() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Know Your Executive Director Us';
		$rows['menu'] = array('name' => 'know-your-executive-director');
		$this->load->view('front/about-us/know-your-executive-director', $rows);
	}
	public function campus() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Campus';
		$rows['menu'] = array('name' => 'campus');
		$this->load->view('front/about-us/campus', $rows);
	}
	public function learningResourceCenter() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Learning Resource Center';
		$rows['menu'] = array('name' => 'learning-resource-center');
		$this->load->view('front/about-us/learning-resource-center', $rows);
	}
	public function hospital() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Hospital';
		$rows['menu'] = array('name' => 'hospital');
		$this->load->view('front/about-us/hospital', $rows);
	}
	public function hostel() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Hostel';
		$rows['menu'] = array('name' => 'hostel');
		$this->load->view('front/about-us/hostel', $rows);
	}
	public function ipdServices() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - IPD Services';
		$rows['menu'] = array('name' => 'ipd-services');
		$this->load->view('front/about-us/ipd-services', $rows);
	}
	public function opdServices() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - OPD Services';
		$rows['menu'] = array('name' => 'opd-services');
		$this->load->view('front/about-us/opd-services', $rows);
	}
	public function officials() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Officials';
    $rows['menu'] = array('name' => 'officials');
    $this->load->view('front/academics/officials', $rows);
}

public function timeTable() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Time Table';
    $rows['menu'] = array('name' => 'time-table');
    $this->load->view('front/academics/time-table', $rows);
}

public function curriculum() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Curriculum';
    $rows['menu'] = array('name' => 'curriculum');
    $this->load->view('front/academics/curriculum', $rows);
}

public function academicCalender() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Academic Calendar';
    $rows['menu'] = array('name' => 'academic-calender');
    $this->load->view('front/academics/academic-calender', $rows);
}

public function list_of_students() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'list-of-students');
    $this->load->view('front/academics/list-of-students', $rows);
}

public function student_hand_book() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'student-hand-book');
    $this->load->view('front/academics/student-hand-book', $rows);
}

// Done by Suraj
public function mbbs_admission() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - MBBS Admission';
	$rows['menu'] = array('name' => 'mbbs-admission');
	$this->load->view('front/academics/mbbs-admission', $rows);
}

public function mbbs_intake_capacity() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - MBBS Intake Capacity';
	$rows['menu'] = array('name' => 'mbbs-intake-capacity');
	$this->load->view('front/academics/mbbs-intake-capacity', $rows);
}


public function superspeciality_curriculum() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Superspeciality Curriculum';
	$rows['menu'] = array('name' => 'superspeciality-curriculum');
	$this->load->view('front/academics/superspeciality-curriculum', $rows);
}

public function superspeciality_academic_calender() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Superspeciality Academic calender';
	$rows['menu'] = array('name' => 'superspeciality-academic-calender');
	$this->load->view('front/academics/superspeciality-academic-calender', $rows);
}

public function superspeciality_student_list() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Superspeciality Student List';
	$rows['menu'] = array('name' => 'superspeciality-student-list');
	$this->load->view('front/academics/superspeciality-student-list', $rows);
}


// End

//kirti//
public function mbbsintership() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' => 'mbbsintership');
    $this->load->view('front/academics/mbbsintership', $rows);
}
public function admission() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' =>'admission');
    $this->load->view('front/academics/admission', $rows);
}

public function postgraduatecurriculum() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' => 'postgraduatecurriculum');
    $this->load->view('front/academics/postgraduatecurriculum', $rows);
}
public function leavepolicy() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' => 'leavepolicy');
    $this->load->view('front/academics/leavepolicy', $rows);
}
public function generalrules() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' => 'generalrules');
    $this->load->view('front/academics/generalrules', $rows);
}
public function studentsupport() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' => 'studentsupport');
    $this->load->view('front/academics/studentsupport', $rows);
}
public function pgstudentlist() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' => 'pgstudentlist');
    $this->load->view('front/academics/pgstudentlist', $rows);
}
public function pghandbook() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' => 'pghandbook');
    $this->load->view('front/academics/pghandbook', $rows);
}
public function academiccalender1() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' => 'academiccalender1');
    $this->load->view('front/academics/academiccalender1', $rows);
}
 public function intakecapacity1() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    $rows['menu'] = array('name' => 'intakecapacity1');
    $this->load->view('front/academics/intakecapacity1', $rows);
    

}
public function research1() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'research1');
	 $this->load->view('front/research/research1', $rows);

}
public function sops() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'sops');
	 $this->load->view('front/research/sops', $rows);

}
public function templateforepd() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'templateforepd');
	 $this->load->view('front/research/templateforepd', $rows);

}
public function templateforpd() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'templateforpd');
	 $this->load->view('front/research/templateforpd', $rows);

}
public function research2018() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'research2018');
	 $this->load->view('front/research/research2018', $rows);

}
public function research2019() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'research2019');
	 $this->load->view('front/research/research2019', $rows);

}
public function research2020() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'research2020');
	 $this->load->view('front/research/research2020', $rows);

}
public function research2021() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'research2021');
	 $this->load->view('front/research/research2021', $rows);

}
public function research2022() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'research2022');
	 $this->load->view('front/research/research2022', $rows);

}
public function research2023() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'research2023');
	 $this->load->view('front/research/research2023', $rows);

}
public function project1() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'project1');
	 $this->load->view('front/research/project1', $rows);

}

public function institutionalethicscommittee() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'institutionalethicscommittee');
	 $this->load->view('front/research/institutionalethicscommittee', $rows);

}
public function templates() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'templates');
	 $this->load->view('front/department/templates', $rows);

}
public function download() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'download');
	 $this->load->view('front/Download/download', $rows);

}
public function attendance1() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'attendance1');
	 $this->load->view('front/attendance1', $rows);

}
public function CMET() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'CMET');
	 $this->load->view('front/CMET', $rows);

}
public function examination12() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'examination12');
	 $this->load->view('front/examination12', $rows);

}
// public function hostel() {
// 	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
// 	$rows['menu'] = array('name' => 'hostel');
// 	 $this->load->view('front/hostel', $rows);

// }
public function Internal() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'Internal');
	 $this->load->view('front/Internal', $rows);

}
public function BMW123() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'BMW123');
	 $this->load->view('front/BMW123', $rows);

}
public function institutional() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'institutional');
	 $this->load->view('front/institutional', $rows);

}
public function researchname() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'researchname');
	 $this->load->view('front/researchname', $rows);

}
public function student12() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'student12');
	 $this->load->view('front/student12', $rows);

}
public function discrimination12() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'discrimination12');
	 $this->load->view('front/discrimination12', $rows);

}
public function Recruitment() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Recruitment';
	$rows['menu'] = array('name' => 'Recruitment');
	$this->load->view('front/Recruitment/recruitment', $rows);
}
public function recurtitement1() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Recruitment';
	$rows['menu'] = array('name' => 'recurtitement1');
	$this->load->view('front/login/recurtitement1', $rows);
}
public function tender() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Recruitment';
	$rows['menu'] = array('name' => 'tender');
	$this->load->view('front/login/tender', $rows);
}

public function department1() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Recruitment';
	$rows['menu'] = array('name' => 'department1');
	$this->load->view('front/login/department1', $rows);
}
public function  hello2() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Recruitment';
	$rows['menu'] = array('name' => 'hello2');
	$this->load->view('front/login/hello2', $rows);
}
public function  world3() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Recruitment';
	$rows['menu'] = array('name' => 'world3');
	$this->load->view('front/login/world3', $rows);
}
public function  digital1() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Recruitment';
	$rows['menu'] = array('name' => 'digital1');
	$this->load->view('front/digital/digital1', $rows);
}
public function  pages1() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Recruitment';
	$rows['menu'] = array('name' => 'pages');
	$this->load->view('front/news/pages1', $rows);
}















//kirti
// Maroof
public function anatomy_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Anatomy Faculty';
    $rows['menu'] = array('name' => 'anatomy-faculty');
    $this->load->view('front/department/anatomy-faculty', $rows);
}

public function about_anatomy() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - About Anatomy';
    $rows['menu'] = array('name' => 'about-anatomy');
    $this->load->view('front/department/about-anatomy', $rows);
}
public function projects_anatomy() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - projects Anatomy';
    $rows['menu'] = array('name' => 'projects-anatomy');
    $this->load->view('front/department/projects-anatomy', $rows);
}
public function research_and_publication_anatomy() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - research and publication anatomy';
    $rows['menu'] = array('name' => 'research-and-publication-anatomy');
    $this->load->view('front/department/research-and-publication-anatomy', $rows);
}
public function currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - currently available services';
    $rows['menu'] = array('name' => 'currently-available-services');
    $this->load->view('front/department/currently-available-services', $rows);
}
public function anatomy_awards_and_honours() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - anatomy awards and honours';
    $rows['menu'] = array('name' => 'anatomy-awards-and-honours');
    $this->load->view('front/department/anatomy-awards-and-honours', $rows);
}
public function learning_resources_anatomy() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - learning resources anatomy';
    $rows['menu'] = array('name' => 'learning-resources-anatomy');
    $this->load->view('front/department/learning-resources-anatomy', $rows);
}
public function expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - expansion plan';
    $rows['menu'] = array('name' => 'expansion-plan');
    $this->load->view('front/department/expansion-plan', $rows);
}
public function courses_offered_anatomy() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - courses offered anatomy';
    $rows['menu'] = array('name' => 'courses-offered-anatomy');
    $this->load->view('front/department/courses-offered-anatomy', $rows);
}
public function anatomy_event() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - anatomy event';
    $rows['menu'] = array('name' => 'anatomy-event');
    $this->load->view('front/department/anatomy-event', $rows);
}

public function anaesthesia_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - anaesthesia faculty';
    $rows['menu'] = array('name' => 'anaesthesia-faculty');
    $this->load->view('front/department/anaesthesia-faculty', $rows);
}
public function about_biochemistry() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - about biochemistry';
    $rows['menu'] = array('name' => 'about-biochemistry');
    $this->load->view('front/department/about-biochemistry', $rows);
}

public function biochemistry_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - biochemistry faculty';
    $rows['menu'] = array('name' => 'biochemistry-faculty');
    $this->load->view('front/department/biochemistry-faculty', $rows);
}
public function biochemistry_lab_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - biochemistry lab timings';
    $rows['menu'] = array('name' => 'biochemistry-lab-timings');
    $this->load->view('front/department/biochemistry-lab-timings', $rows);
}
public function biochemistry_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - biochemistry currently available services';
    $rows['menu'] = array('name' => 'biochemistry-currently-available-services');
    $this->load->view('front/department/biochemistry-currently-available-services', $rows);
}
public function biochemistry_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - biochemistry expansion plan';
    $rows['menu'] = array('name' => 'biochemistry-expansion-plan');
    $this->load->view('front/department/biochemistry-expansion-plan', $rows);
}
public function biochemistry_research_and_publications() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - biochemistry research and publications';
    $rows['menu'] = array('name' => 'biochemistry-research-and-publications');
    $this->load->view('front/department/biochemistry-research-and-publications', $rows);
}
public function about_anesthesiology() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - about anesthesiology';
    $rows['menu'] = array('name' => 'about-anesthesiology');
    $this->load->view('front/department/about-anesthesiology', $rows);
}

public function anaesthesia_library() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - anaesthesia library';
    $rows['menu'] = array('name' => 'anaesthesia-library');
    $this->load->view('front/department/anaesthesia-library', $rows);
}
public function currently_available_services_1() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - expansion plan 1';
    $rows['menu'] = array('name' => 'currently-available-services-1');
    $this->load->view('front/department/currently-available-services-1', $rows);
}
public function expansion_plan_1() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - expansion plan 1';
    $rows['menu'] = array('name' => 'expansion-plan-1');
    $this->load->view('front/department/expansion-plan-1', $rows);
}
public function opd_timings_anasethesia() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - expansion plan 1';
    $rows['menu'] = array('name' => 'opd-timings-anasethesia');
    $this->load->view('front/department/opd-timings-anasethesia', $rows);
}
public function research_and_publications() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - research and publications';
    $rows['menu'] = array('name' => 'research-and-publications');
    $this->load->view('front/department/research-and-publications', $rows);
}



// Maroof
//Ehtesham

public function about_community_medicine() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - About Community Medicine';
    $rows['menu'] = array('name' => 'about-community-medicine');
    $this->load->view('front/department/about-community-medicine', $rows);
}
public function community_medicine_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'community-medicine-faculty');
    $this->load->view('front/department/community-medicine-faculty', $rows);
}
public function about_dentistry() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - about dentistry';
    $rows['menu'] = array('name' => 'about-dentistry');
    $this->load->view('front/department/about-dentistry', $rows);
}
public function dentistry_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - dentistry faculty';
    $rows['menu'] = array('name' => 'dentistry-faculty');
    $this->load->view('front/department/dentistry-faculty', $rows);
}
public function dentistry_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'dentistry-currently-available-services');
    $this->load->view('front/department/dentistry-currently-available-services', $rows);
}
public function dentistry_OPD_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'dentistry-OPD-timings');
    $this->load->view('front/department/dentistry-OPD-timings', $rows);
}
public function dentistry_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'dentistry-expansion-plan');
    $this->load->view('front/department/dentistry-expansion-plan', $rows);
}
public function dentistry_research_and_publication() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'dentistry-research-and-publication');
    $this->load->view('front/department/dentistry-research-and-publication', $rows);
}
public function about_dermatology_venereology_and_leprology() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-dermatology-venereology-and-leprology');
    $this->load->view('front/department/about-dermatology-venereology-and-leprology', $rows);
}
public function dermatology_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'dermatology-faculty');
    $this->load->view('front/department/dermatology-faculty', $rows);
}
public function dermatology_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'dermatology-currently-available-services');
    $this->load->view('front/department/dermatology-currently-available-services', $rows);
}

public function dermatology_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'dermatology-expansion-plan');
    $this->load->view('front/department/dermatology-expansion-plan', $rows);
}
public function dermatology_OPD_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'dermatology-OPD-timings');
    $this->load->view('front/department/dermatology-OPD-timings', $rows);
}
public function dermatology_research_and_publication() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'dermatology-research-and-publication');
    $this->load->view('front/department/dermatology-research-and-publication', $rows);
}
public function about_endocrinology_and_metabolism() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-endocrinology-and-metabolism');
    $this->load->view('front/department/about-endocrinology-and-metabolism', $rows);
}
public function endocrinology_and_metabolism_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'endocrinology-and-metabolism-faculty');
    $this->load->view('front/department/endocrinology-and-metabolism-faculty', $rows);
}
public function endocrinology_and_metabolism_OPD_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'endocrinology-and-metabolism-OPD-timings');
    $this->load->view('front/department/endocrinology-and-metabolism-OPD-timings', $rows);
}
public function endocrinology_and_metabolism_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'endocrinology-and-metabolism-expansion-plan');
    $this->load->view('front/department/endocrinology-and-metabolism-expansion-plan', $rows);
}
public function about_ENT() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-ENT');
    $this->load->view('front/department/about-ENT', $rows);
}
public function ENT_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'ENT-faculty');
    $this->load->view('front/department/ENT-faculty', $rows);
}
public function ENT_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'ENT-currently-available-services');
    $this->load->view('front/department/ENT-currently-available-services', $rows);
}
public function ENT_OPD_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'ENT-OPD-timings');
    $this->load->view('front/department/ENT-OPD-timings', $rows);
}
public function ENT_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'ENT-expansion-plan');
    $this->load->view('front/department/ENT-expansion-plan', $rows);
}
public function ENT_research_and_publications() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'ENT-research-and-publications');
    $this->load->view('front/department/ENT-research-and-publications', $rows);
}
public function ENT_honors_and_awards() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'ENT-honors-and-awards');
    $this->load->view('front/department/ENT-honors-and-awards', $rows);
}
public function ENT_events() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'ENT-events');
    $this->load->view('front/department/ENT-events', $rows);
}
public function about_forensic_Medicine_and_Toxicology() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-forensic-medicine-and-toxicology');
    $this->load->view('front/department/about-forensic-medicine-and-toxicology', $rows);
}
public function forensic_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'forensic-faculty');
    $this->load->view('front/department/forensic-faculty', $rows);
}
public function forensic_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'forensic-currently-available-services');
    $this->load->view('front/department/forensic-currently-available-services', $rows);
}
public function forensic_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'forensic-expansion-plan');
    $this->load->view('front/department/forensic-expansion-plan', $rows);
}
public function forensic_research_and_publications() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'forensic-research-and-publications');
    $this->load->view('front/department/forensic-research-and-publications', $rows);
}
public function forensic_medicine_and_toxicology_library() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'forensic-medicine-and-toxicology-library');
    $this->load->view('front/department/forensic-medicine-and-toxicology-library', $rows);
}
public function about_neurosurgery() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-neurosurgery');
    $this->load->view('front/department/about-neurosurgery', $rows);
}
public function neurosurgery_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neurosurgery-faculty');
    $this->load->view('front/department/neurosurgery-faculty', $rows);
}
public function neurosurgery_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neurosurgery-currently-available-services');
    $this->load->view('front/department/neurosurgery-currently-available-services', $rows);
}
public function neurosurgery_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neurosurgery-expansion-plan');
    $this->load->view('front/department/neurosurgery-expansion-plan', $rows);
}//8th
public function about_nuclear_medicine() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-nuclear-medicine');
    $this->load->view('front/department/about-nuclear-medicine', $rows);
}
public function nuclear_medicine_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'nuclear-medicine-faculty');
    $this->load->view('front/department/nuclear-medicine-faculty', $rows);
}//9th
public function about_obstetrics_and_gynaecology() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-obstetrics-and-gynaecology');
    $this->load->view('front/department/about-obstetrics-and-gynaecology', $rows);
}
public function obstetrics_and_gynaecology_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'obstetrics-and-gynaecology-faculty');
    $this->load->view('front/department/obstetrics-and-gynaecology-faculty', $rows);
}
public function obstetrics_and_gynaecology_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'obstetrics-and-gynaecology-currently-available-services');
    $this->load->view('front/department/obstetrics-and-gynaecology-currently-available-services', $rows);
}
public function obstetrics_and_gynaecology_OPD_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'obstetrics-and-gynaecology-OPD-timings');
    $this->load->view('front/department/obstetrics-and-gynaecology-OPD-timings', $rows);
}
public function obstetrics_and_gynaecology_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'obstetrics-and-gynaecology-expansion-plan');
    $this->load->view('front/department/obstetrics-and-gynaecology-expansion-plan', $rows);
}
public function obstetrics_and_gynaecology_research_and_publication() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'obstetrics-and-gynaecology-research-and-publication');
    $this->load->view('front/department/obstetrics-and-gynaecology-research-and-publication', $rows);
}//10th
public function about_ophthalmology() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-ophthalmology');
    $this->load->view('front/department/about-ophthalmology', $rows);
}
public function ophthalmology_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'ophthalmology-faculty');
    $this->load->view('front/department/ophthalmology-faculty', $rows);
}
//academics
public function curriculum_msc() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'curriculum-msc');
    $this->load->view('front/academics/curriculum-msc', $rows);
}
public function student_list_msc() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'student-list-msc');
    $this->load->view('front/academics/student-list-msc', $rows);
}
public function academic_calendar_msc() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'academic-calendar-msc');
    $this->load->view('front/academics/academic-calendar-msc', $rows);
}
public function minutes_of_meeting() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'minutes-of-meeting');
    $this->load->view('front/academics/minutes-of-meeting', $rows);
}
public function courses_offered() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'courses-offered');
    $this->load->view('front/academics/courses-offered', $rows);
}















//Ehtesham


//muakkir
public function about_general_medicine() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-general-medicine');
    $this->load->view('front/department/about-general-medicine', $rows);
}
public function general_medicine_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-medicine-faculty');
    $this->load->view('front/department/general-medicine-faculty', $rows);
}
public function general_medicine_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-medicine-services');
    $this->load->view('front/department/general-medicine-services', $rows);
}
public function general_and_medicine_opd_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-and-medicine-opd-timings');
    $this->load->view('front/department/general-and-medicine-opd-timings', $rows);
}
public function general_medicine_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-medicine-expansion-plan');
    $this->load->view('front/department/general-medicine-expansion-plan', $rows);
}
public function general_medi_research_and_publication() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-medi-research-and-publication');
    $this->load->view('front/department/general-medi-research-and-publication', $rows);
}
public function general_medicine_scope_of_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-medicine-scope-of-services');
    $this->load->view('front/department/general-medicine-scope-of-services', $rows);
}
public function general_medicine_honours_and_awards() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-medicine-honours-and-awards');
    $this->load->view('front/department/general-medicine-honours-and-awards', $rows);
}
public function about_general_surgery() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-general-surgery');
    $this->load->view('front/department/about-general-surgery', $rows);
}
public function general_surgery_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-surgery-faculty');
    $this->load->view('front/department/general-surgery-faculty', $rows);
}
public function general_surgery_opd_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-surgery-opd-timings');
    $this->load->view('front/department/general-surgery-opd-timings', $rows);
}
public function general_surgery_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-surgery-expansion-plan');
    $this->load->view('front/department/general-surgery-expansion-plan', $rows);
}
public function general_surgery_research_and_publication() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-surgery-research-and-publication');
    $this->load->view('front/department/general-surgery-research-and-publication', $rows);
}
public function general_surgery_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'general-surgery-available-services');
    $this->load->view('front/department/general-surgery-available-services', $rows);
}
public function about_microbiology() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-microbiology');
    $this->load->view('front/department/about-microbiology', $rows);
}
public function microbiology_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'microbiology-faculty');
    $this->load->view('front/department/microbiology-faculty', $rows);
}
public function microbiology_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'microbiology-expansion-plan');
    $this->load->view('front/department/microbiology-expansion-plan', $rows);
}
public function microbiology_research_and_publications() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'microbiology-research-and-publications');
    $this->load->view('front/department/microbiology-research-and-publications', $rows);
}
public function microbiology_library() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'microbiology-library');
    $this->load->view('front/department/microbiology-library', $rows);
}
public function microbiology_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'microbiology-currently-available-services');
    $this->load->view('front/department/microbiology-currently-available-services', $rows);
}
public function microbiology_honours_and_awards() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'microbiology-honours-and-awards');
    $this->load->view('front/department/microbiology-honours-and-awards', $rows);
}
public function about_nephrology() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-nephrology');
    $this->load->view('front/department/about-nephrology', $rows);
}
public function nephrology_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'nephrology-faculty');
    $this->load->view('front/department/nephrology-faculty', $rows);
}
public function nephrology_current_available_sevices() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'nephrology-current-available-services');
    $this->load->view('front/department/nephrology-current-available-services', $rows);
}
public function nephrology_opd_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'nephrology-opd-timings');
    $this->load->view('front/department/nephrology-opd-timings', $rows);
}
public function nephrology_research() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'nephrology-research');
    $this->load->view('front/department/nephrology-research', $rows);
}
public function nephrology_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'nephrology-expansion-plan');
    $this->load->view('front/department/nephrology-expansion-plan', $rows);
}
public function nephrology_library() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'nephrology-library');
    $this->load->view('front/department/nephrology-library', $rows);
}
public function about_neonatology() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-neonatology');
    $this->load->view('front/department/about-neonatology', $rows);
}
public function neonatology_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neonatology-faculty');
    $this->load->view('front/department/neonatology-faculty', $rows);
}
public function neonatology_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neonatology-currently-available-services');
    $this->load->view('front/department/neonatology-currently-available-services', $rows);
}
public function neonatology_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neonatology-expansion-plan');
    $this->load->view('front/department/neonatology-expansion-plan', $rows);
}
public function neonatology_opd_timings() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neonatology-opd-timings');
    $this->load->view('front/department/neonatology-opd-timings', $rows);
}
public function neonatology_research_and_publications() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neonatology-research-and-publications');
    $this->load->view('front/department/neonatology-research-and-publications', $rows);
}
public function neonatology_library() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neonatology-library');
    $this->load->view('front/department/neonatology-library', $rows);
}
public function about_neurology() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'about-neurology');
    $this->load->view('front/department/about-neurology', $rows);
}
public function neurology_faculty() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neurology-faculty');
    $this->load->view('front/department/neurology-faculty', $rows);
}
public function neurology_expansion_plan() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neurology-expansion-plan');
    $this->load->view('front/department/neurology-expansion-plan', $rows);
}
public function neurology_currently_available_services() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'neurology-currently-available-services');
    $this->load->view('front/department/neurology-currently-available-services', $rows);
}
public function nirf() {
    $rows['title'] = 'All India Institute of Medical Sciences, Nagpur - List Of Students';
    $rows['menu'] = array('name' => 'nirf');
    $this->load->view('front/NIRF/nirf', $rows);
}
//muakkir
//ashwin
public function aboutcardiology() {
    	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
    	$rows['menu'] = array('name' => 'aboutcardiology');
    	$this->load->view('front/department/aboutcardiology', $rows);
}


public function cardiologycurrentlyavailableservices() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
		$rows['menu'] = array('name' => 'cardiologycurrentlyavailableservices');
		$this->load->view('front/department/cardiologycurrentlyavailableservices', $rows);
}	
	
public function cardiologyfaculty() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
		$rows['menu'] = array('name' => 'cardiologyfaculty');
		$this->load->view('front/department/cardiologyfaculty', $rows);
}
			
public function cardiologyopdtiming() {
			$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
			$rows['menu'] = array('name' => 'cardiologyopdtiming');
			$this->load->view('front/department/cardiologyopdtiming', $rows);
}
public function BurnsandPlasticSurgeryFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'BurnsandPlasticSurgeryFaculty');
	 $this->load->view('front/department/BurnsandPlasticSurgeryFaculty', $rows);
	}


public function AboutPlasticSurgery() {
		$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
		$rows['menu'] = array('name' => 'BurnsandPlasticSurgeryFaculty');
		 $this->load->view('front/department/AboutPlasticSurgery', $rows);
}	


public function BurnandplasticSurgeryOPDTimings() {
			$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
			$rows['menu'] = array('name' => 'BurnandplasticSurgeryOPDTimings');
			 $this->load->view('front/department/BurnandplasticSurgeryOPDTimings', $rows);
}	

public function BurnandplasticSurgeryScopeofservices() {
				$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
				$rows['menu'] = array('name' => 'BurnandplasticSurgeryScopeofservices');
				 $this->load->view('front/department/BurnandplasticSurgeryScopeofservices', $rows);
}	

public function BurnandplasticSurgeryHonorsandAwards() {
					$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
					$rows['menu'] = array('name' => 'BurnandplasticSurgeryHonorsandAwards');
					 $this->load->view('front/department/BurnandplasticSurgeryHonorsandAwards', $rows);
}	





//ashwin
//Mansvi


public function RadioDiagnosis() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadioDiagnosis');
	 $this->load->view('front/department/RadioDiagnosis', $rows);
}
public function AboutRadioDiagnosis() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutRadioDiagnosis');
	 $this->load->view('front/department/AboutRadioDiagnosis', $rows);
}
public function RadioDiagnosisFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadioDiagnosisFaculty');
	 $this->load->view('front/department/RadioDiagnosisFaculty', $rows);
}
public function RadioDiagnosisServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadioDiagnosisServices');
	 $this->load->view('front/department/RadioDiagnosisServices', $rows);
}
public function RadioDiagnosisExpansionPlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadioDiagnosisExpansionPlan');
	 $this->load->view('front/department/RadioDiagnosisExpansionPlan', $rows);
}
public function RadioDiagnosisResearchAndPublications() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadioDiagnosisResearchAndPublications');
	 $this->load->view('front/department/RadioDiagnosisResearchAndPublications', $rows);
}
public function RadioDiagnosisLibrary() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadioDiagnosisLibrary');
	 $this->load->view('front/department/RadioDiagnosisLibrary', $rows);
}

public function AboutSurgicalGastroenterology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutSurgicalGastroenterology');
	 $this->load->view('front/department/AboutSurgicalGastroenterology', $rows);


}
public function SurgicalGastroenterologyFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'SurgicalGastroenterologyFaculty');
	 $this->load->view('front/department/SurgicalGastroenterologyFaculty', $rows);


}
public function SurgicalGastroenterologyServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'SurgicalGastroenterologyServices');
	 $this->load->view('front/department/SurgicalGastroenterologyServices', $rows);


}
public function SurgicalGastroenterologyExpansionPlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'SurgicalGastroenterologyExpansionPlan');
	 $this->load->view('front/department/SurgicalGastroenterologyExpansionPlan', $rows);


}
public function PhysicalMedicineandRehabilitation() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysicalMedicineandRehabilitation');
	 $this->load->view('front/department/PhysicalMedicineandRehabilitation', $rows);
}
public function PhysicalMedicineandRehabilitationFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysicalMedicineandRehabilitationFaculty');
	 $this->load->view('front/department/PhysicalMedicineandRehabilitationFaculty', $rows);
}
public function PhysicalMedicineandRehabilitationServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysicalMedicineandRehabilitationServices');
	 $this->load->view('front/department/PhysicalMedicineandRehabilitationServices', $rows);
}
public function PhysicalMedicineandRehabilitationOPDTimings() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysicalMedicineandRehabilitationOPDTimings');
	 $this->load->view('front/department/PhysicalMedicineandRehabilitationOPDTimings', $rows);
}
public function PhysicalMedicineandRehabilitationExpansionPlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysicalMedicineandRehabilitationExpansionPlan');
	 $this->load->view('front/department/PhysicalMedicineandRehabilitationExpansionPlan', $rows);
}
//Mansvi 
public function AboutPharmacology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutPharmacology');
	 $this->load->view('front/department/AboutPharmacology', $rows);
}
public function FacultyPharmacology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'FacultyPharmacology');
	 $this->load->view('front/department/FacultyPharmacology', $rows);
}
public function ServicesPharmacology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'ServicesPharmacology');
	 $this->load->view('front/department/ServicesPharmacology', $rows);
}
public function ResearchPharmacology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'ResearchPharmacology');
	 $this->load->view('front/department/ResearchPharmacology', $rows);
}
public function LibraryPharmacology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'LibraryPharmacology');
	 $this->load->view('front/department/LibraryPharmacology', $rows);
}
public function ExpansionPlanPharmacology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'ExpansionPlanPharmacology');
	 $this->load->view('front/department/ExpansionPlanPharmacology', $rows);
}
public function DrugPharmacology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'DrugPharmacology');
	 $this->load->view('front/department/DrugPharmacology', $rows);
}




public function AboutPediatricsSurgery() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - About Pediatrics Surgery';
	$rows['menu'] = array('name' => 'AboutPediatricsSurgery');
	 $this->load->view('front/department/AboutPediatricsSurgery', $rows);
}
public function PediatricsSurgeryFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Pediatrics Surgery Faculty';
	$rows['menu'] = array('name' => 'PediatricsSurgeryFaculty');
	 $this->load->view('front/department/PediatricsSurgeryFaculty', $rows);
}
public function PediatricsSurgeryServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Pediatrics Surgery Services';
	$rows['menu'] = array('name' => 'PediatricsSurgeryServices');
	 $this->load->view('front/department/PediatricsSurgeryServices', $rows);
}
public function PediatricsSurgeryOPDTimings() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Pediatrics Surgery OPD Timings';
	$rows['menu'] = array('name' => 'PediatricsSurgeryOPDTimings');
	 $this->load->view('front/department/PediatricsSurgeryOPDTimings', $rows);
}
public function PediatricsSurgeryExpansionPlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Pediatrics Surgery Expansion Plan';
	$rows['menu'] = array('name' => 'PediatricsSurgeryExpansionPlan');
	 $this->load->view('front/department/PediatricsSurgeryExpansionPlan', $rows);
}


public function CurrentTenders() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Current Tenders';
	$rows['menu'] = array('name' => 'CurrentTenders');
	$this->load->view('front/Tenders/CurrentTenders', $rows);
}
public function ArchivedTenders() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Archived Tenders';
	$rows['menu'] = array('name' => 'ArchivedTenders');
	$this->load->view('front/Tenders/ArchivedTenders', $rows);
}
public function AwardedTenders() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Awarded Tenders';
	$rows['menu'] = array('name' => 'AwardedTenders');
	$this->load->view('front/Tenders/AwardedTenders', $rows);
}




























//Mansvi
//Sakshi
public function AboutPulmonaryMedicine() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutPulmonaryMedicine');
	 $this->load->view('front/department/AboutPulmonaryMedicine', $rows);
}

public function PulmonaryMedicineFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PulmonaryMedicineFaculty');
	 $this->load->view('front/department/PulmonaryMedicineFaculty', $rows);
}


public function PulmonaryMedicineServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PulmonaryMedicineServices');
	 $this->load->view('front/department/PulmonaryMedicineServices', $rows);
}


public function PulmonaryMedicineOPDTimings() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PulmonaryMedicineOPDTimings');
	 $this->load->view('front/department/PulmonaryMedicineOPDTimings', $rows);
}


public function PulmonaryMedicineExpansionPlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PulmonaryMedicineExpansionPlan');
	 $this->load->view('front/department/PulmonaryMedicineExpansionPlan', $rows);
}
//sakshi day 21-05-25  Physiology

 public function AboutPhysiology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutPhysiology');
	 $this->load->view('front/department/AboutPhysiology', $rows);
}


public function PhysiologyFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysiologyFaculty');
	 $this->load->view('front/department/PhysiologyFaculty', $rows);
}

public function PhysiologyServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysiologyServices');
	 $this->load->view('front/department/PhysiologyServices', $rows);
}


public function PhysiologyOPDTimings() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysiologyOPDTimings');
	 $this->load->view('front/department/PhysiologyOPDTimings', $rows);
}


public function PhysiologyExpansionPlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysiologyExpansionPlan');
	 $this->load->view('front/department/PhysiologyExpansionPlan', $rows);
}


public function PhysiologyResearchandPublications() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PhysiologyResearchandPublications');
	 $this->load->view('front/department/PhysiologyResearchandPublications', $rows);
}
//new
public function AboutPediatric() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutPediatric');
	 $this->load->view('front/department/AboutPediatric', $rows);

}


public function PediatricFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PediatricFaculty');
	 $this->load->view('front/department/PediatricFaculty', $rows);

}



public function PediatricsOPDTiming() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PediatricsOPDTiming');
	 $this->load->view('front/department/PediatricsOPDTiming', $rows);

}




public function PediatricsFuturePlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PediatricsFuturePlan');
	 $this->load->view('front/department/PediatricsFuturePlan', $rows);

}




public function PediatricsResearchandPublications() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PediatricsResearchandPublications');
	 $this->load->view('front/department/PediatricsResearchandPublications', $rows);

}




public function PediatricsLibrary() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PediatricsLibrary');
	 $this->load->view('front/department/PediatricsLibrary', $rows);

}



public function PediatricSubspeciality() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PediatricSubspeciality');
	 $this->load->view('front/department/PediatricSubspeciality', $rows);

}


public function Achievements() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'Achievements');
	 $this->load->view('front/department/Achievements', $rows);

}



public function ScopeofHealthcareServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'ScopeofHealthcareServices');
	 $this->load->view('front/department/ScopeofHealthcareServices', $rows);

}


public function table1() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Awarded Tenders';
	$rows['menu'] = array('name' =>'table1');
	$this->load->view('front/Sickle/table1', $rows);
}
public function table2() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Awarded Tenders';
	$rows['menu'] = array('name' =>'table2');
	$this->load->view('front/Sickle/table2', $rows);
}
public function table3() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Awarded Tenders';
	$rows['menu'] = array('name' =>'table3');
	$this->load->view('front/Sickle/table3', $rows);
}

public function table4() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Awarded Tenders';
	$rows['menu'] = array('name' =>'table4');
	$this->load->view('front/Sickle/table4', $rows);
}
public function table5() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Awarded Tenders';
	$rows['menu'] = array('name' =>'table5');
	$this->load->view('front/Sickle/table5', $rows);
}
public function table6() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Awarded Tenders';
	$rows['menu'] = array('name' =>'table6');
	$this->load->view('front/Sickle/table6', $rows);
}










































//Sakshi
//Arpit
public function AboutRadiationOncology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutRadiationOncology');
	 $this->load->view('front/department/AboutRadiationOncology', $rows);

}
public function RadiationOncologyFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadiationOncologyFaculty');
	 $this->load->view('front/department/RadiationOncologyFaculty', $rows);

}
public function RadiationOncologyEvent() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadiationOncologyEvent');
	 $this->load->view('front/department/RadiationOncologyEvent', $rows);

}
public function RadiationOncologyOPDTiming() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadiationOncologyOPDTiming');
	 $this->load->view('front/department/RadiationOncologyOPDTiming', $rows);

}
public function RadiationOncologyCurrentlyAvailableServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadiationOncologyCurrentlyAvailableServices');
	 $this->load->view('front/department/RadiationOncologyCurrentlyAvailableServices', $rows);

}
public function RadiationOncologyExpansionplan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadiationOncologyExpansionplan');
	 $this->load->view('front/department/RadiationOncologyExpansionplan', $rows);

}
public function RadiationOncologyResearchandPublication() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'RadiationOncologyResearchandPublication');
	 $this->load->view('front/department/RadiationOncologyResearchandPublication', $rows);

}
public function AboutPsychiatry() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutPsychiatry');
	 $this->load->view('front/department/AboutPsychiatry', $rows);

} 
public function PsychiatryFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PsychiatryFaculty');
	 $this->load->view('front/department/PsychiatryFaculty', $rows);

}   
public function PsychiatryCurrentlyAvailableServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PsychiatryCurrentlyAvailableServices');
	 $this->load->view('front/department/PsychiatryCurrentlyAvailableServices', $rows);

} 
public function PsychiatryExpansionPlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PsychiatryExpansionPlan');
	 $this->load->view('front/department/PsychiatryExpansionPlan', $rows);

}   
public function PsychiatryOPDTimings() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PsychiatryOPDTimings');
	 $this->load->view('front/department/PsychiatryOPDTimings', $rows);

}
public function PsychiatryResearchandPublications() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PsychiatryResearchandPublications');
	 $this->load->view('front/department/PsychiatryResearchandPublications', $rows);

}
public function PsychiatryEvent() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PsychiatryEvent');
	 $this->load->view('front/department/PsychiatryEvent', $rows);

}
public function TeleManasEvent() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'TeleManasEvent');
	 $this->load->view('front/department/TeleManasEvent', $rows);

}




























//Rohan
public function AboutNursingCollege() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutNursingCollege');
	 $this->load->view('front/department/AboutNursingCollege', $rows);
}

public function NursingCollegeFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'NursingCollegeFaculty');
	 $this->load->view('front/department/NursingCollegeFaculty', $rows);

}

public function NursingCoursesOffered() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'NursingCoursesOffered');
	 $this->load->view('front/department/NursingCoursesOffered', $rows);

}

public function NursingAcademicFacilities() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'NursingAcademicFacilities');
	 $this->load->view('front/department/NursingAcademicFacilities', $rows);
}

public function NursingExpansionPlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'NursingExpansionPlan');
	 $this->load->view('front/department/NursingExpansionPlan', $rows);

}

public function NursingCollegeEventsinDepartment() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'NursingCollegeEventsinDepartment');
	 $this->load->view('front/department/NursingCollegeEventsinDepartment', $rows);

}
//Ayush
public function Abouttransfusionmedicine() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'Abouttransfusionmedicine');
	 $this->load->view('front/department/Abouttransfusionmedicine', $rows);
}
public function Transfusionmedicinefaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'Transfusionmedicinefaculty');
	 $this->load->view('front/department/Transfusionmedicinefaculty', $rows);
}

public function Transfusionmedicineevent() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'Transfusionmedicineevent');
	 $this->load->view('front/department/Transfusionmedicineevent', $rows);
}
public function AboutPathology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutPathology');
	 $this->load->view('front/department/AboutPathology', $rows);
}
	
public function PathologyFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PathologyFaculty');
	 $this->load->view('front/department/PathologyFaculty', $rows);
}

public function PathologyServices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PathologyServices');
	 $this->load->view('front/department/PathologyServices', $rows);
}

public function PathologyExpansionPlan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PathologyExpansionPlan');
	 $this->load->view('front/department/PathologyExpansionPlan', $rows);
}

public function PathologyResearchandPublications() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PathologyResearchandPublications');
	 $this->load->view('front/department/PathologyResearchandPublications', $rows);
}
public function PathologyLibrary() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'PathologyLibrary');
	 $this->load->view('front/department/PathologyLibrary', $rows);
}

public function donation() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - Donation';
	$rows['menu'] = array('name' => 'donation');
	$this->load->view('front/donation', $rows);
}

















//Ayush
// Rukaiyya


public function AboutAyush() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutAyush');
	 $this->load->view('front/department/AboutAyush', $rows);

}

public function AboutFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AboutFaculty');
	 $this->load->view('front/department/AboutFaculty', $rows);

}
public function AyushCurrentlyavailableservices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'AyushCurrentlyavailableservices');
	 $this->load->view('front/department/AyushCurrentlyavailableservices', $rows);
}
// Rukaiyya
//chhagan
public function aboutophthalmology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'aboutophthalmology');
	 $this->load->view('front/department/aboutophthalmology', $rows);

}

public function ophthalmologyfaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'ophthalmologyfaculty');
	 $this->load->view('front/department/ophthalmologyfaculty', $rows);

}

public function ophthalmologyopdtimings() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'ophthalmologyopdtimings');
	 $this->load->view('front/department/ophthalmologyopdtimings', $rows);

}
public function ophthalmologyexpansionplan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'ophthalmologyexpansionplan');
	 $this->load->view('front/department/ophthalmologyexpansionplan', $rows);

}
public function research_and_publication() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'research_and_publication');
	 $this->load->view('front/department/research_and_publication', $rows);

}
public function ophthalmologylibrary() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'ophthalmologylibrary');
	 $this->load->view('front/department/ophthalmologylibrary', $rows);

}
public function ophthalmologyevent() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'ophthalmologyevent');
	 $this->load->view('front/department/ophthalmologyevent', $rows);

}

public function ophthalmologycurrentlyavailableservices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'ophthalmologycurrentlyavailableservices');
	 $this->load->view('front/department/ophthalmologycurrentlyavailableservices', $rows);

}
public function ikshanameyebank() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'ikshanameyebank');
	 $this->load->view('front/department/ikshanameyebank', $rows);

}
//chhagan
//SHREYASH_GALLERY_SECTION
public function photo_gallery() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'photo_gallery');
	 $this->load->view('front/gallery/photo_gallery', $rows);

}

public function photo_gallery_p2() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'photo_gallery_p2');
	 $this->load->view('front/gallery/photo_gallery_p2', $rows);

}

public function photo_gallery_p3() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'photo_gallery_p3');
	 $this->load->view('front/gallery/photo_gallery_p3', $rows);

}

public function photo_gallery_p4() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'photo_gallery_p4');
	 $this->load->view('front/gallery/photo_gallery_p4', $rows);

}

public function photo_gallery_p5() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'photo_gallery_p5');
	 $this->load->view('front/gallery/photo_gallery_p5', $rows);

}

public function photo_gallery_p6() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'photo_gallery_p6');
	 $this->load->view('front/gallery/photo_gallery_p6', $rows);

}

public function photo_gallery_p7() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'photo_gallery_p7');
	 $this->load->view('front/gallery/photo_gallery_p7', $rows);

}

public function photo_gallery_p8() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'photo_gallery_p8');
	 $this->load->view('front/gallery/photo_gallery_p8', $rows);

}

public function video_gallery() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'video_gallery');
	 $this->load->view('front/gallery/video_gallery', $rows);

}
//Tejas
public function aboutorthopedics() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'aboutorthopedics');
	 $this->load->view('front/department/aboutorthopedics', $rows);

}

public function orthopedicsfaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'orthopedicsfaculty');
	 $this->load->view('front/department/orthopedicsfaculty', $rows);

}

public function orthopedicscurrentlyavailableservices() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'orthopedicscurrentlyavailableservices');
	 $this->load->view('front/department/orthopedicscurrentlyavailableservices', $rows);

}

public function orthopedicsOPDtimings() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'orthopedicsOPDtimings');
	 $this->load->view('front/department/orthopedicsOPDtimings', $rows);

}

public function orthopedicsexpansionplan() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'orthopedicsexpansionplan');
	 $this->load->view('front/department/orthopedicsexpansionplan', $rows);

}

public function orthopedicslibrary() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'orthopedicslibrary');
	 $this->load->view('front/department/orthopedicslibrary', $rows);

}

public function orthopedicsresearchandpublication() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur - mbbsintership';
	$rows['menu'] = array('name' => 'orthopedicsresearchandpublication');
	 $this->load->view('front/department/orthopedicsresearchandpublication', $rows);

}
//Tejas
//chhagan
public function abouturology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'abouturology');
	 $this->load->view('front/department/abouturology', $rows);

}
public function opdtimingsurology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'opdtimingsurology');
	 $this->load->view('front/department/opdtimingsurology', $rows);

}
public function urologyfaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'urologyfaculty');
	 $this->load->view('front/department/urologyfaculty', $rows);

}
public function aboutsurgicaloncology() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'aboutsurgicaloncology');
	 $this->load->view('front/department/aboutsurgicaloncology', $rows);

}
public function SurgicalOncologyFaculty() {
	$rows['title'] = 'All India Institute of Medical Sciences, Nagpur -mbbsintership';
	$rows['menu'] = array('name' => 'SurgicalOncologyFaculty');
	 $this->load->view('front/department/SurgicalOncologyFaculty', $rows);

}
//chhagan



//kirti









































}
?>