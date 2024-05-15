@extends('layouts/policy')
@section('title',  'Privacy Policy')
@section('body')
@section('stylesheets')
<style>
        [data-custom-class='body'], [data-custom-class='body'] * {
                background: transparent !important;
              }
      [data-custom-class='title'], [data-custom-class='title'] * {
                font-family: Arial !important;
      font-size: 26px !important;
      color: #000000 !important;
              }
      [data-custom-class='subtitle'], [data-custom-class='subtitle'] * {
                font-family: Arial !important;
      color: #595959 !important;
      font-size: 14px !important;
              }
      [data-custom-class='heading_1'], [data-custom-class='heading_1'] * {
                font-family: Arial !important;
      font-size: 19px !important;
      color: #000000 !important;
              }
      [data-custom-class='heading_2'], [data-custom-class='heading_2'] * {
                font-family: Arial !important;
      font-size: 17px !important;
      color: #000000 !important;
              }
      [data-custom-class='body_text'], [data-custom-class='body_text'] * {
                color: #595959 !important;
      font-size: 14px !important;
      font-family: Arial !important;
              }
      [data-custom-class='link'], [data-custom-class='link'] * {
                color: #3030F1 !important;
      font-size: 14px !important;
      font-family: Arial !important;
      word-break: break-word !important;
              }
      </style>
      <style>
                      ul {
                        list-style-type: square;
                      }
                      ul > li > ul {
                        list-style-type: circle;
                      }
                      ul > li > ul > li > ul {
                        list-style-type: square;
                      }
                      ol li {
                        font-family: Arial ;
                      }
                    </style>
@endsection         


                <div data-custom-class="body">
                  <div>
                      <strong>
                        <span style="font-size: 26px;">
                          <span data-custom-class="title">
                            <bdt class="block-component"></bdt>
                            <bdt class="question">ABOUT US</bdt>
                            <bdt class="statement-end-if-in-editor"></bdt>
                          </span>
                        </span>
                      </strong>
                    </div>

                  <p style="color: rgb(89, 89, 89); font-size: 15px;">Welcome to Arivoo LMS, a product of Adamas Tech Consulting Private Limited,  a leading provider of education technology solutions. We're committed to revolutionizing education management and creating a future where learning is accessible to all.</p>

                  <p style="color: rgb(89, 89, 89); font-size: 15px;"><strong>Our Vision:</strong> At Adamas Tech Consulting Private Limited, our vision is to transform the education landscape by providing cutting-edge technology solutions that empower students, educators, and institutions. We envision a future where education is inclusive, personalized, and transformative.</p>

                  <p style="color: rgb(89, 89, 89); font-size: 15px;"><strong>Our Products:</strong> In addition to Arivoo LMS, we offer a range of other products designed to enhance the educational experience:</p>

                  <ul>
                    <li style="color: rgb(89, 89, 89); font-size: 15px;">Arivoo UMS (University Management System): Streamline operations and enhance academic excellence for higher education institutions.</li>
                    <li style="color: rgb(89, 89, 89); font-size: 15px;">Arivoo SMS (School Management System): Simplify administrative tasks and improve communication for K-12 schools.</li>
                  </ul>

                  <p style="color: rgb(89, 89, 89); font-size: 15px;"><strong>Learn More:</strong> For more information about our <a href="{{ route('terms_of_use') }}">Terms of Use</a> and <a href="{{ route('privacy') }}">Privacy Policy</a>, please visit our Terms of Use and Privacy Policy pages.</p>

                </div>

@endsection