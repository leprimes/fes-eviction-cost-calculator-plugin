<form id="eviction-calculator-form">
    <label>County:</label>
    <select name="county" required>
        <option value="">Select</option>
        <option value="la">Los Angeles</option>
        <option value="orange">Orange</option>
        <option value="riverside">Riverside</option>
        <option value="san_bernardino">San Bernardino</option>
        <option value="kern">Kern</option>
        <option value="san_diego">San Diego</option>
    </select>

    <label>Eviction Type:</label>
    <select name="eviction_type" required>
        <option value="">Select</option>
        <option value="residential">Residential</option>
        <option value="commercial">Commercial</option>
    </select>

    <label>Rent Owed:</label>
    <select name="amount" required>
        <option value="">Select</option>
        <option value="under_10k">Under $10,000</option>
        <option value="10k_25k">$10,000 – $25,000 (+$200)</option>
        <option value="over_25k">Over $25,000 (+$300)</option>
    </select>

    <fieldset>
        <legend>Additional Services</legend>

        <!-- Collections / judgments / recording 
        <label><input type="checkbox" name="extras[]" value="mobile_home_title_search"> Mobile Home Title Search (+$75)</label>
        <label><input type="checkbox" name="extras[]" value="prep_585_default_judgment"> Preparation of 585 Default Judgment (+$250)</label>
        <label><input type="checkbox" name="extras[]" value="preparing_issuance_recording"> Preparing, Issuance and Recording (+$142.50)</label>
        <label><input type="checkbox" name="extras[]" value="renewal_of_judgment"> Renewal of Judgment Costs (+$175)</label>
        <label><input type="checkbox" name="extras[]" value="small_claims_demand_letter"> Small Claims Demand Letter (+$75)</label>
        -->
        <!-- Small claims service with qty for additional defendants 
        <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap;margin: .25rem 0 1rem;">
            <label style="margin:0;">
                <input type="checkbox" name="extras[]" value="small_claims_service_base"> Small Claims Service – up to 2 defendants (+$400)
            </label>
            <label style="margin-left:1rem;">
                Additional defendants:
                <input type="number" min="0" step="1" name="extra_defendants" value="0" style="width:80px;">
                <span>(+$100 each)</span>
            </label>
        </div>
        
        <label><input type="checkbox" name="extras[]" value="warehouseman_sale"> Warehouseman Sale (+$1,185)</label>
        <label><input type="checkbox" name="extras[]" value="bankruptcy_relief"> Bankruptcy Relief (+$1,500)</label>
        -->

        <!-- Ex Parte (first hour) 
        <hr>
        -->
        <strong>Ex Parte Appearance (First Hour)</strong><br>
        <label><input type="checkbox" name="extras[]" value="exparte_kern"> Kern (+$795)</label>
        <label><input type="checkbox" name="extras[]" value="exparte_los_angeles"> Los Angeles (+$595)</label>
        <label><input type="checkbox" name="extras[]" value="exparte_orange"> Orange (+$595)</label>
        <label><input type="checkbox" name="extras[]" value="exparte_riverside"> Riverside (+$495)</label>
        <label><input type="checkbox" name="extras[]" value="exparte_san_bernardino"> San Bernardino (+$495)</label>
        <label><input type="checkbox" name="extras[]" value="exparte_san_diego"> San Diego (+$795)</label>
        <label><input type="checkbox" name="extras[]" value="exparte_joshua_tree"> Joshua Tree (+$795)</label>

        <!-- Trial Appearance (first hour) -->
        <hr>
        <strong>Trial Appearance (First Hour)</strong><br>
        <label><input type="checkbox" name="extras[]" value="trial_kern"> Kern (+$795)</label>
        <label><input type="checkbox" name="extras[]" value="trial_los_angeles"> Los Angeles (+$595)</label>
        <label><input type="checkbox" name="extras[]" value="trial_orange"> Orange (+$595)</label>
        <label><input type="checkbox" name="extras[]" value="trial_riverside"> Riverside (+$495)</label>
        <label><input type="checkbox" name="extras[]" value="trial_san_bernardino"> San Bernardino (+$495)</label>
        <label><input type="checkbox" name="extras[]" value="trial_san_diego"> San Diego (+$795)</label>
        <label><input type="checkbox" name="extras[]" value="trial_joshua_tree"> Joshua Tree (+$795)</label>

        <label><input type="checkbox" name="extras[]" value="deposition_appearance"> Deposition Appearance (+$795)</label>
        <label><input type="checkbox" name="extras[]" value="sub_in_at_trial"> Sub In at Trial (+$795)</label>

        <!-- Motions / discovery -->
        <hr>
        <label><input type="checkbox" name="extras[]" value="prep_deposition_responses"> Preparation of Deposition Responses (+$750)</label>
        <label><input type="checkbox" name="extras[]" value="opp_to_defendants_motion"> Opposition to Defendant’s Motion (+$450)</label>
        <label><input type="checkbox" name="extras[]" value="remand_motion"> Remand Motion (+$1,500)</label>
        <label><input type="checkbox" name="extras[]" value="settlement_agreement"> Settlement Agreement (+$350)</label>
        <label><input type="checkbox" name="extras[]" value="stipulations"> Stipulations (+$375)</label>
        <label><input type="checkbox" name="extras[]" value="summary_judgment_motion"> Summary Judgment Motion (+$1,500)</label>
        <label><input type="checkbox" name="extras[]" value="decl_non_compliance"> Declaration of Non-Compliance (+$575)</label>
        <label><input type="checkbox" name="extras[]" value="propound_discovery"> Propound Discovery (+$450)</label>
        <label><input type="checkbox" name="extras[]" value="respond_to_discovery"> Respond to Discovery Propounded on Plaintiff (+$450)</label>

        <!-- Service / lockout / posting -->
        <hr>
        <label><input type="checkbox" name="extras[]" value="posting_order_unserved"> Posting Order (Unable to Serve Tenant) (+$150)</label>
        <label><input type="checkbox" name="extras[]" value="pre_judgment_claim"> Pre-Judgment Claim – delays eviction 5 days (+$50)</label>
        <label><input type="checkbox" name="extras[]" value="reposting_for_lockout"> Reposting for Lockout (+$350)</label>
        <label><input type="checkbox" name="extras[]" value="sheriff_lockout"> Sheriff Lockout Service (+$215)</label>

        <!-- Money judgment / foreclosure -->
        <label><input type="checkbox" name="extras[]" value="prep_file_money_judgment_585"> Preparation & Filing of Money Judgment (585) (+$250)</label>
        <label><input type="checkbox" name="extras[]" value="prep_service_foreclosure_notice"> Preparation & Service of Foreclosure Notice (+$250)</label>

        <!-- Notices -->
        <hr>
        <label><input type="checkbox" name="extras[]" value="3d_commercial_notice"> 3-Day Commercial Notice (+$350)</label>
        <label><input type="checkbox" name="extras[]" value="3d_cov_with_3d_quit"> 3-Day COV Notice with 3-Day to Quit (+$425)</label>
        <label><input type="checkbox" name="extras[]" value="3d_covenant_notice"> 3-Day Covenant Notice (+$175)</label>
        <label><input type="checkbox" name="extras[]" value="3d_pay_or_quit"> 3-Day Notice to Pay or Quit (+$175)</label>
        <label><input type="checkbox" name="extras[]" value="3d_to_quit"> 3-Day to Quit Notice (+$350)</label>
        <label><input type="checkbox" name="extras[]" value="3_3_60_day_notice"> 3/3/60 Day Notice (+$175)</label>
        <label><input type="checkbox" name="extras[]" value="30_day_notice"> 30-Day Notice (+$175)</label>
        <label><input type="checkbox" name="extras[]" value="30_day_notice_escrow"> 30-Day Notice / Escrow (+$250)</label>
        <label><input type="checkbox" name="extras[]" value="30_day_notice_tenancy_at_will"> 30-Day Notice Tenancy at Will (+$250)</label>
        <label><input type="checkbox" name="extras[]" value="60_day_notice"> 60-Day Notice (+$175)</label>
        <label><input type="checkbox" name="extras[]" value="60_day_ab_exempt_notice"> 60-Day w/ AB Exempt Notice (+$400)</label>
        <label><input type="checkbox" name="extras[]" value="7_14_day_notice"> 7 & 14 Day Notice (+$175)</label>
        <label><input type="checkbox" name="extras[]" value="90_day_notice"> 90-Day Notice (+$175)</label>
        <label><input type="checkbox" name="extras[]" value="90_day_section8_notice"> 90-Day Section 8 Notice (+$250)</label>
        <label><input type="checkbox" name="extras[]" value="forcible_detainer_notice"> Forcible Detainer Notice (+$250)</label>
        <label><input type="checkbox" name="extras[]" value="change_terms_of_tenancy_notice"> Notice of Change of Terms of Tenancy (+$250)</label>

        <!-- Letters / claims / jury -->
        <hr>
        <label><input type="checkbox" name="extras[]" value="attorney_letters"> Attorney Letters (+$350)</label>
        <label><input type="checkbox" name="extras[]" value="third_party_claim"> Third Party Claim (+$175)</label>
        <label><input type="checkbox" name="extras[]" value="jury_trial_prep"> Jury Trial Preparation (+$2,500)</label>
        <label><input type="checkbox" name="extras[]" value="jury_trial_retainer"> Jury Trial Retainer (+$7,500)</label>
    </fieldset>

    <button type="submit">Calculate Cost</button>
</form>

<div id="eviction-cost-result"></div>